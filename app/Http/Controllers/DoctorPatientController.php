<?php

namespace App\Http\Controllers;

use App\Models\Patient;

class DoctorPatientController extends Controller
{
    public function index()
    {
        $patients = Patient::paginate(15);
        return view('doctor.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('doctor.patients.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female,other'],
        ], [
            'name.required' => 'Nama pasien harus diisi',
            'date_of_birth.required' => 'Tanggal lahir harus diisi',
            'date_of_birth.date' => 'Format tanggal tidak valid',
            'date_of_birth.before' => 'Tanggal lahir harus sebelum hari ini',
            'gender.required' => 'Jenis kelamin harus dipilih',
            'gender.in' => 'Jenis kelamin tidak valid',
        ]);

        Patient::create($validated);

        return redirect()->route('doctor.patients.index')
            ->with('success', 'Data pasien berhasil ditambahkan');
    }

    public function show(Patient $patient)
    {
        $examinations = $patient->examinations()->latest('examined_at')->paginate(10);
        return view('doctor.patients.show', compact('patient', 'examinations'));
    }

    public function edit(Patient $patient)
    {
        return view('doctor.patients.edit', compact('patient'));
    }

    public function update(Patient $patient)
    {
        $validated = request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female,other'],
        ]);

        $patient->update($validated);

        return redirect()->route('doctor.patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('doctor.patients.index')
            ->with('success', 'Data pasien berhasil dihapus');
    }
}
