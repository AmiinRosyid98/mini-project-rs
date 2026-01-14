<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExaminationRequest;
use App\Models\Examination;
use App\Models\Patient;
use App\Services\AuditLogService;

class ExaminationController extends Controller
{
    public function __construct(private AuditLogService $auditLogService) {}

    public function create(Patient $patient)
    {
        $this->authorize('create', Examination::class);
        return view('doctor.examinations.create', compact('patient'));
    }

    public function store(StoreExaminationRequest $request)
    {
        $validated = $request->validated();
        $validated['doctor_id'] = auth()->id();

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
            $validated['attachment_path'] = $path;
        }

        $examination = Examination::create($validated);
        $this->auditLogService->logCreate($examination);

        return redirect()->route('doctor.examinations.create', $examination->patient)
            ->with('success', 'Pemeriksaan berhasil ditambahkan');
    }
}
