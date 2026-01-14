<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrescriptionRequest;
use App\Http\Requests\UpdatePrescriptionRequest;
use App\Models\Examination;
use App\Models\Prescription;
use App\Services\AuditLogService;
use App\Services\MedicineApiService;
use App\Services\PrescriptionService;

class PrescriptionController extends Controller
{
    public function __construct(
        private PrescriptionService $prescriptionService,
        private MedicineApiService $medicineApiService,
        private AuditLogService $auditLogService
    ) {}

    public function create(Examination $examination)
    {
        $this->authorize('create', Prescription::class);
        $this->authorize('view', $examination);

        $medicines = $this->medicineApiService->getMedicines();

        return view('doctor.prescriptions.create', compact('examination', 'medicines'));
    }

    public function store(StorePrescriptionRequest $request)
    {
        $validated = $request->validated();
        $examination = Examination::findOrFail($validated['examination_id']);

        $this->authorize('view', $examination);

        $prescription = $this->prescriptionService->createPrescription(
            $examination,
            $validated['items']
        );

        $this->auditLogService->logCreate($prescription);

        return redirect()->route('doctor.prescriptions.edit', $prescription)
            ->with('success', 'Resep berhasil dibuat');
    }

    public function edit(Prescription $prescription)
    {
        $this->authorize('update', $prescription);

        $medicines = $this->medicineApiService->getMedicines();

        return view('doctor.prescriptions.edit', compact('prescription', 'medicines'));
    }

    public function update(Prescription $prescription, UpdatePrescriptionRequest $request)
    {
        $this->authorize('update', $prescription);

        $originalValues = $prescription->getAttributes();

        $validated = $request->validated();
        $updatedPrescription = $this->prescriptionService->updatePrescription(
            $prescription,
            $validated['items']
        );

        $this->auditLogService->logUpdate($updatedPrescription, $originalValues);

        return redirect()->route('doctor.prescriptions.edit', $updatedPrescription)
            ->with('success', 'Resep berhasil diperbarui');
    }
}
