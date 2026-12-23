<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReceiptController extends Controller
{
    public function downloadReceipt(Invoice $invoice): Response|BinaryFileResponse
    {
        Gate::authorize('view', $invoice);

        abort_unless($invoice->status === 'paid', 403, 'Receipt is only available for paid invoices.');

        $invoice->load([
            'lease.tenant',
            'lease.room',
            'payments' => fn ($q) => $q->where('status', 'approved')->latest('paid_at'),
        ]);

        $payment = $invoice->payments->first();

        $pdf = Pdf::loadView('receipts.payment', compact('invoice', 'payment'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("kuitansi-{$invoice->invoice_number}.pdf");
    }
}
