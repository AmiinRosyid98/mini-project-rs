<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Prescription;

class PaymentService
{
    /**
     * Create payment for prescription
     */
    public function createPayment(Prescription $prescription, int $pharmacistId): Payment
    {
        $payment = Payment::create([
            'prescription_id' => $prescription->id,
            'pharmacist_id' => $pharmacistId,
            'paid_at' => now(),
            'total_amount' => $prescription->total_price,
        ]);

        $prescription->markAsPaid();

        return $payment;
    }
}
