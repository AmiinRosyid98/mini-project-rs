<?php

namespace App\Http\Controllers;

use App\Models\Prescription;

class PharmacistPrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with(['examination.patient', 'examination.doctor'])
            ->draft()
            ->latest()
            ->paginate(15);

        return view('pharmacist.prescriptions.index', compact('prescriptions'));
    }

    public function show(Prescription $prescription)
    {
        $this->authorize('view', $prescription);

        return view('pharmacist.prescriptions.show', compact('prescription'));
    }
}
