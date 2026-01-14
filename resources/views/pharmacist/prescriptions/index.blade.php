@extends('layouts.app')

@section('title', 'Daftar Resep')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1>Daftar Resep Menunggu Pembayaran</h1>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($prescriptions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prescriptions as $prescription)
                            <tr>
                                <td>{{ $prescription->examination->patient->name }}</td>
                                <td>{{ $prescription->examination->doctor->name }}</td>
                                <td>{{ $prescription->examination->examined_at->format('d-m-Y H:i') }}</td>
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

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $prescriptions->links() }}
            </div>
        @else
            <p class="text-muted">Tidak ada resep menunggu pembayaran</p>
        @endif
    </div>
</div>
@endsection
