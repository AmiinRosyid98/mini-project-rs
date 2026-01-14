@extends('layouts.app')

@section('title', 'Buat Pemeriksaan')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">Buat Pemeriksaan Baru</h1>

        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">Pasien: {{ $patient->name }}</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('doctor.examinations.store') }}" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="patient_id" value="{{ $patient->id }}">

                    <div class="mb-3">
                        <label for="examined_at" class="form-label">Tanggal & Waktu Pemeriksaan</label>
                        <input type="datetime-local" class="form-control @error('examined_at') is-invalid @enderror" id="examined_at" name="examined_at" value="{{ old('examined_at') }}" required>
                        @error('examined_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h6 class="mt-4 mb-3">Tanda Vital</h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="height" class="form-label">Tinggi Badan (cm)</label>
                            <input type="number" step="0.01" class="form-control @error('height') is-invalid @enderror" id="height" name="height" value="{{ old('height') }}">
                            @error('height')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="weight" class="form-label">Berat Badan (kg)</label>
                            <input type="number" step="0.01" class="form-control @error('weight') is-invalid @enderror" id="weight" name="weight" value="{{ old('weight') }}">
                            @error('weight')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="systole" class="form-label">Tekanan Sistolik (mmHg)</label>
                            <input type="number" class="form-control @error('systole') is-invalid @enderror" id="systole" name="systole" value="{{ old('systole') }}">
                            @error('systole')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="diastole" class="form-label">Tekanan Diastolik (mmHg)</label>
                            <input type="number" class="form-control @error('diastole') is-invalid @enderror" id="diastole" name="diastole" value="{{ old('diastole') }}">
                            @error('diastole')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="heart_rate" class="form-label">Detak Jantung (bpm)</label>
                            <input type="number" class="form-control @error('heart_rate') is-invalid @enderror" id="heart_rate" name="heart_rate" value="{{ old('heart_rate') }}">
                            @error('heart_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="respiration_rate" class="form-label">Frekuensi Pernapasan (bpm)</label>
                            <input type="number" class="form-control @error('respiration_rate') is-invalid @enderror" id="respiration_rate" name="respiration_rate" value="{{ old('respiration_rate') }}">
                            @error('respiration_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="temperature" class="form-label">Suhu Badan (°C)</label>
                            <input type="number" step="0.01" class="form-control @error('temperature') is-invalid @enderror" id="temperature" name="temperature" value="{{ old('temperature') }}">
                            @error('temperature')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="attachment" class="form-label">Lampiran (PDF/JPG/PNG, max 5MB)</label>
                        <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png">
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Pemeriksaan</button>
                        <a href="{{ route('doctor.patients.show', $patient) }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
