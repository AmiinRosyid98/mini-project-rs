@extends('layouts.app')

@section('title', 'Detail Pasien')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Pasien</h5>
                <div>
                    <a href="{{ route('doctor.patients.edit', $patient) }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ route('doctor.patients.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Nama</div>
                    <div class="col-md-8">{{ $patient->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Lahir</div>
                    <div class="col-md-8">{{ $patient->date_of_birth->format('d-m-Y') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Umur</div>
                    <div class="col-md-8">{{ $patient->age }} tahun</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Jenis Kelamin</div>
                    <div class="col-md-8">
                        @if($patient->gender === 'male')
                            Laki-laki
                        @elseif($patient->gender === 'female')
                            Perempuan
                        @else
                            Lainnya
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Riwayat Pemeriksaan</h5>
                <a href="{{ route('doctor.examinations.create', $patient) }}" class="btn btn-sm btn-primary">
                    Tambah Pemeriksaan
                </a>
            </div>
            <div class="card-body">
                @if($examinations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Dokter</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($examinations as $examination)
                                    <tr>
                                        <td>{{ $examination->examined_at->format('d-m-Y H:i') }}</td>
                                        <td>{{ $examination->doctor->name }}</td>
                                        <td>{{ Str::limit($examination->notes, 50) }}</td>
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

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $examinations->links() }}
                    </div>
                @else
                    <p class="text-muted">Belum ada pemeriksaan untuk pasien ini</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
