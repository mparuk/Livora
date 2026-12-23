<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPaymentController extends Controller
{
    public function approve(Payment $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment) {
            $now = now();

            $payment->update([
                'status' => 'approved',
                'verified_by' => auth()->id(),
                'verified_at' => $now,
                'paid_at' => $payment->paid_at ?? $now,
            ]);

            $payment->invoice->update([
                'status' => 'paid',
            ]);
        });

        $message = app()->getLocale() === 'id'
            ? "Pembayaran untuk tagihan {$payment->invoice->invoice_number} telah disetujui."
            : "Payment for invoice {$payment->invoice->invoice_number} has been approved.";

        return back()->with('success', $message);
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5'],
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            $invoice = $payment->invoice;
            $nextStatus = $invoice->due_date->lt(now()->startOfDay()) ? 'overdue' : 'unpaid';

            $invoice->update([
                'status' => $nextStatus,
            ]);
        });

        $message = app()->getLocale() === 'id'
            ? "Pembayaran untuk tagihan {$payment->invoice->invoice_number} ditolak."
            : "Payment for invoice {$payment->invoice->invoice_number} has been rejected.";

        return back()->with('success', $message);
    }

    public function recordCash(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['nullable', 'numeric', 'min:1'],
            'paid_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($invoice, $validated) {
            $now = now();

            Payment::create([
                'invoice_id' => $invoice->id,
                'user_id' => $invoice->lease?->user_id ?? auth()->id(),
                'payment_method' => 'cash',
                'amount' => $validated['amount'] ?? $invoice->amount,
                'status' => 'approved',
                'verified_by' => auth()->id(),
                'verified_at' => $now,
                'paid_at' => $validated['paid_at'] ?? $now,
            ]);

            $invoice->update([
                'status' => 'paid',
            ]);
        });

        $message = app()->getLocale() === 'id'
            ? "Pembayaran tunai untuk tagihan {$invoice->invoice_number} berhasil dicatat."
            : "Cash payment for invoice {$invoice->invoice_number} has been recorded.";

        return back()->with('success', $message);
    }
}
