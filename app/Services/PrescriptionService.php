<?php

namespace App\Services;

use App\Models\Examination;
use App\Models\Prescription;
use App\Models\PrescriptionItem;

class PrescriptionService
{
    /**
     * Create prescription with items
     */
    public function createPrescription(Examination $examination, array $items): Prescription
    {
        $prescription = Prescription::create([
            'examination_id' => $examination->id,
            'status' => 'draft',
            'total_price' => 0,
        ]);

        $totalPrice = 0;
        foreach ($items as $item) {
            $subtotal = $item['unit_price'] * $item['quantity'];
            $totalPrice += $subtotal;

            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medicine_id' => $item['medicine_id'],
                'medicine_name' => $item['medicine_name'],
                'unit_price' => $item['unit_price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal,
            ]);
        }

        $prescription->update(['total_price' => $totalPrice]);

        return $prescription;
    }

    /**
     * Update prescription items
     */
    public function updatePrescription(Prescription $prescription, array $items): Prescription
    {
        // Delete existing items
        PrescriptionItem::where('prescription_id', $prescription->id)->delete();

        $totalPrice = 0;
        foreach ($items as $item) {
            $subtotal = $item['unit_price'] * $item['quantity'];
            $totalPrice += $subtotal;

            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medicine_id' => $item['medicine_id'],
                'medicine_name' => $item['medicine_name'],
                'unit_price' => $item['unit_price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal,
            ]);
        }

        $prescription->update(['total_price' => $totalPrice]);

        return $prescription->fresh();
    }
}
