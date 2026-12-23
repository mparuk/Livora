<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TenantInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $invoices = Invoice::query()
            ->with(['lease.room', 'payments'])
            ->whereHas('lease', fn ($q) => $q->where('user_id', $user->id))
            ->latest('period')
            ->get();

        $activeInvoice = $invoices->firstWhere('status', '!=', 'paid');
        $pastInvoices = $invoices->where('status', 'paid');

        return view('tenant.invoices', compact('invoices', 'activeInvoice', 'pastInvoices'));
    }

    public function uploadProof(Request $request, Invoice $invoice): RedirectResponse
    {
        Gate::authorize('pay', $invoice);

        $validated = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'paid_at' => ['nullable', 'date'],
            'amount' => ['nullable', 'numeric', 'min:1'],
        ]);

        $proofPath = $request->file('proof')->store('payment-proofs', 'public');

        DB::transaction(function () use ($request, $invoice, $validated, $proofPath) {
            Payment::create([
                'invoice_id' => $invoice->id,
                'user_id' => $request->user()->id,
                'payment_method' => 'transfer',
                'amount' => $validated['amount'] ?? $invoice->amount,
                'proof_path' => $proofPath,
                'status' => 'pending',
                'paid_at' => $validated['paid_at'] ?? now(),
            ]);

            $invoice->update([
                'status' => 'pending_verification',
            ]);
        });

        $message = app()->getLocale() === 'id'
            ? 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi admin.'
            : 'Payment proof uploaded and pending admin verification.';

        return back()->with('success', $message);
    }
}
