@extends('layouts.app')

@section('title', 'Detail Resep')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <h1 class="mb-4">Detail Resep</h1>

        <div class="card mb-4">
            <div class="card-header bg-light">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Pasien:</strong> {{ $prescription->examination->patient->name }}<br>
                        <strong>Umur:</strong> {{ $prescription->examination->patient->age }} tahun<br>
                        <strong>Jenis Kelamin:</strong>
                        @if($prescription->examination->patient->gender === 'male')
                            Laki-laki
                        @elseif($prescription->examination->patient->gender === 'female')
                            Perempuan
                        @else
                            Lainnya
                        @endif
                    </div>
                    <div class="col-md-6 text-end">
                        <strong>Dokter:</strong> {{ $prescription->examination->doctor->name }}<br>
                        <strong>Tanggal Pemeriksaan:</strong> {{ $prescription->examination->examined_at->format('d-m-Y H:i') }}<br>
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $prescription->isDraft() ? 'warning' : 'success' }}">
                            {{ $prescription->isDraft() ? 'Draft' : 'Terbayar' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Daftar Obat</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prescription->items as $item)
                                <tr>
                                    <td>{{ $item->medicine_name }}</td>
                                    <td class="text-end">Rp {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="border-top: 2px solid #dee2e6; font-weight: bold; font-size: 1.1em;">
                                <td colspan="3" class="text-end">Total:</td>
                                <td class="text-end">Rp {{ number_format($prescription->total_price, 2, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @if($prescription->isDraft())
                    <form method="POST" action="{{ route('pharmacist.prescriptions.pay', $prescription) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Konfirmasi pembayaran resep ini?')">
                            <i class="bi bi-check-circle"></i> Proses Pembayaran
                        </button>
                    </form>
                @else
                    <a href="{{ route('pharmacist.payments.receipt', $prescription->payment) }}" class="btn btn-info btn-lg" target="_blank">
                        <i class="bi bi-download"></i> Unduh Kwitansi
                    </a>
                    <p class="mt-3 text-muted">
                        <strong>Dibayar pada:</strong> {{ $prescription->payment->paid_at->format('d-m-Y H:i') }}<br>
                        <strong>Dibayar oleh:</strong> {{ $prescription->payment->pharmacist->name }}
                    </p>
                @endif

                <a href="{{ route('pharmacist.prescriptions.index') }}" class="btn btn-secondary btn-lg">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
