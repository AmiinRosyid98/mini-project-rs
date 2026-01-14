<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Prescription;
use App\Services\AuditLogService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService,
        private AuditLogService $auditLogService
    ) {}

    public function store(Prescription $prescription)
    {
        $this->authorize('view', $prescription);
        $this->authorize('create', Payment::class);

        $payment = $this->paymentService->createPayment($prescription, auth()->id());
        $this->auditLogService->logCreate($payment);

        return redirect()->route('pharmacist.payments.receipt', $payment)
            ->with('success', 'Pembayaran berhasil diproses');
    }

    public function receipt(Payment $payment)
    {
        $this->authorize('view', $payment);

        $pdf = Pdf::loadView('pdf.receipt', compact('payment'));

        return $pdf->download('receipt-' . $payment->id . '.pdf');
    }
}
