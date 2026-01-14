@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Pemeriksaan</h5>
                <p class="card-text display-4">{{ $examinationsCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Pasien</h5>
                <p class="card-text display-4">{{ $patientsCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Resep</h5>
                <p class="card-text display-4">{{ $prescriptionsCount }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Pemeriksaan Terakhir</h5>
    </div>
    <div class="card-body">
        @if($recentExaminations->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Pasien</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentExaminations as $examination)
                            <tr>
                                <td>{{ $examination->patient->name }}</td>
                                <td>{{ $examination->examined_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if($examination->prescription)
                                        <a href="{{ route('doctor.prescriptions.edit', $examination->prescription) }}" class="btn btn-sm btn-info">
                                            Lihat Resep
                                        </a>
                                    @else
                                        <a href="{{ route('doctor.prescriptions.create', $examination) }}" class="btn btn-sm btn-primary">
                                            Buat Resep
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Belum ada pemeriksaan</p>
        @endif
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('doctor.patients.index') }}" class="btn btn-primary">
        Kelola Pasien
    </a>
</div>
@endsection
