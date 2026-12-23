<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Lease;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', now()->format('Y-m'));
        $status = $request->input('status', 'all');
        $search = trim((string) $request->input('search', ''));

        $baseQuery = Invoice::query()
            ->with(['lease.tenant', 'lease.room', 'payments'])
            ->when($period !== '', fn ($q) => $q->where('period', $period));

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'unpaid' => (clone $baseQuery)->where('status', 'unpaid')->count(),
            'pending_verification' => (clone $baseQuery)->where('status', 'pending_verification')->count(),
            'paid' => (clone $baseQuery)->where('status', 'paid')->count(),
            'overdue' => (clone $baseQuery)->where('status', 'overdue')->count(),
        ];

        $invoices = (clone $baseQuery)
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('lease.tenant', fn ($t) => $t->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.invoices', compact('invoices', 'counts', 'period', 'status', 'search'));
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'period' => ['required', 'date_format:Y-m'],
        ]);

        $period = $validated['period'];
        $activeLeases = Lease::active()->get();

        if ($activeLeases->isEmpty()) {
            $message = app()->getLocale() === 'id'
                ? 'Tidak ada kontrak sewa aktif untuk dibuatkan tagihan.'
                : 'No active leases found to generate invoices.';

            return back()->with('error', $message);
        }

        $createdCount = 0;

        DB::transaction(function () use ($activeLeases, $period, &$createdCount) {
            $periodDate = Carbon::createFromFormat('Y-m', $period);
            $prefix = 'LIV-' . $periodDate->format('Ym') . '-';
            $sequence = Invoice::where('period', $period)->count();

            foreach ($activeLeases as $lease) {
                $dueDay = min((int) ($lease->due_day ?? 10), $periodDate->daysInMonth);
                $dueDate = $periodDate->copy()->day($dueDay)->toDateString();

                $invoice = Invoice::firstOrCreate(
                    [
                        'lease_id' => $lease->id,
                        'period' => $period,
                    ],
                    [
                        'invoice_number' => $prefix . str_pad((string) (++$sequence), 4, '0', STR_PAD_LEFT),
                        'due_date' => $dueDate,
                        'amount' => $lease->monthly_price,
                        'status' => 'unpaid',
                    ]
                );

                if ($invoice->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        });

        $message = app()->getLocale() === 'id'
            ? "{$createdCount} tagihan baru berhasil dibuat untuk periode {$period}."
            : "{$createdCount} new invoice(s) generated for {$period}.";

        return back()->with('success', $message);
    }
}
