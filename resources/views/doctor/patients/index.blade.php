@extends('layouts.app')

@section('title', 'Daftar Pasien')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Daftar Pasien</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('doctor.patients.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> Tambah Pasien
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($patients->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal Lahir</th>
                            <th>Umur</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients as $patient)
                            <tr>
                                <td>{{ $patient->name }}</td>
                                <td>{{ $patient->date_of_birth->format('d-m-Y') }}</td>
                                <td>{{ $patient->age }} tahun</td>
                                <td>
                                    @if($patient->gender === 'male')
                                        Laki-laki
                                    @elseif($patient->gender === 'female')
                                        Perempuan
                                    @else
                                        Lainnya
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('doctor.patients.show', $patient) }}" class="btn btn-sm btn-info">
                                        Lihat
                                    </a>
                                    <a href="{{ route('doctor.patients.edit', $patient) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('doctor.patients.destroy', $patient) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $patients->links() }}
            </div>
        @else
            <p class="text-muted">Belum ada pasien</p>
        @endif
    </div>
</div>
@endsection
