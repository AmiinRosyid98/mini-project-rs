@extends('layouts.app')

@section('title', 'Dashboard Farmasis')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Resep Draft</h5>
                <p class="card-text display-4">{{ $draftPrescriptionsCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Resep Terbayar</h5>
                <p class="card-text display-4">{{ $paidPrescriptionsCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Pendapatan</h5>
                <p class="card-text display-5">Rp {{ number_format($totalRevenue, 2, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Resep Menunggu Pembayaran</h5>
    </div>
    <div class="card-body">
        @if($recentPrescriptions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPrescriptions as $prescription)
                            <tr>
                                <td>{{ $prescription->examination->patient->name }}</td>
                                <td>{{ $prescription->examination->doctor->name }}</td>
                                <td>Rp {{ number_format($prescription->total_price, 2, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('pharmacist.prescriptions.show', $prescription) }}" class="btn btn-sm btn-info">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Tidak ada resep menunggu pembayaran</p>
        @endif
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('pharmacist.prescriptions.index') }}" class="btn btn-primary">
        Lihat Semua Resep
    </a>
</div>
@endsection
