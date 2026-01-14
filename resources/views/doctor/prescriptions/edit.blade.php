@extends('layouts.app')

@section('title', 'Edit Resep')

@section('styles')
<style>
    .medicine-item {
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
        background-color: #f8f9fa;
    }
    .medicine-item .btn-remove {
        float: right;
    }
    .subtotal-row {
        font-weight: bold;
        font-size: 1.1em;
        border-top: 2px solid #dee2e6;
        padding-top: 10px;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <h1 class="mb-4">Edit Resep</h1>

        @if(!$prescription->isDraft())
            <div class="alert alert-warning">
                <strong>Perhatian!</strong> Resep ini sudah dibayar dan tidak dapat diubah lagi.
            </div>
            <a href="{{ route('doctor.patients.show', $prescription->examination->patient) }}" class="btn btn-secondary">
                Kembali
            </a>
        @else
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Pasien:</strong> {{ $prescription->examination->patient->name }}<br>
                            <strong>Umur:</strong> {{ $prescription->examination->patient->age }} tahun
                        </div>
                        <div class="col-md-6 text-end">
                            <strong>Dokter:</strong> {{ $prescription->examination->doctor->name }}<br>
                            <strong>Tanggal Pemeriksaan:</strong> {{ $prescription->examination->examined_at->format('d-m-Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('doctor.prescriptions.update', $prescription) }}" id="prescriptionForm">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Obat</h5>
                    </div>
                    <div class="card-body">
                        <div id="medicinesContainer">
                            @foreach($prescription->items as $index => $item)
                                <div class="medicine-item" data-index="{{ $index }}">
                                    <button type="button" class="btn btn-sm btn-danger btn-remove" onclick="removeMedicine({{ $index }})">
                                        Hapus
                                    </button>

                                    <div class="mb-3">
                                        <label class="form-label">Pilih Obat</label>
                                        <select class="form-select medicine-select" name="items[{{ $index }}][medicine_id]" onchange="updateMedicineInfo({{ $index }})" required>
                                            <option value="">-- Pilih Obat --</option>
                                            @foreach($medicines as $medicine)
                                                <option value="{{ $medicine['id'] }}" data-name="{{ $medicine['name'] }}" @selected($item->medicine_id === $medicine['id'])>
                                                    {{ $medicine['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <input type="hidden" name="items[{{ $index }}][medicine_name]" class="medicine-name" value="{{ $item->medicine_name }}">

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Harga Satuan (Rp)</label>
                                            <input type="number" step="0.01" class="form-control unit-price" name="items[{{ $index }}][unit_price]" value="{{ $item->unit_price }}" onchange="calculateSubtotal({{ $index }})" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Jumlah</label>
                                            <input type="number" class="form-control quantity" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" onchange="calculateSubtotal({{ $index }})" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Subtotal</label>
                                            <div class="form-control-plaintext fw-bold subtotal">
                                                Rp {{ number_format($item->subtotal, 2, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" class="btn btn-success mt-3" onclick="addMedicine()">
                            + Tambah Obat Lainnya
                        </button>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 offset-md-4">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Total Harga:</strong>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <strong class="total-price">Rp {{ number_format($prescription->total_price, 2, ',', '.') }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Perbarui Resep
                    </button>
                    <a href="{{ route('doctor.patients.show', $prescription->examination->patient) }}" class="btn btn-secondary btn-lg">
                        Batal
                    </a>
                </div>
            </form>
        @endif
    </div>
</div>

<script>
// Global medicines data
const medicinesData = {!! json_encode($medicines) !!};
let medicineCount = {{ count($prescription->items) }};

function getMedicineSelectOptions() {
    let options = '<option value="">-- Pilih Obat --</option>';
    medicinesData.forEach(medicine => {
        options += `<option value="${medicine.id}" data-name="${medicine.name}">${medicine.name}</option>`;
    });
    return options;
}

function updateMedicineInfo(index) {
    const select = document.querySelector(`[name="items[${index}][medicine_id]"]`);
    const nameInput = document.querySelector(`[name="items[${index}][medicine_name]"]`);
    const option = select.options[select.selectedIndex];
    nameInput.value = option.dataset.name || '';
}

function addMedicine() {
    const container = document.getElementById('medicinesContainer');
    const newIndex = medicineCount;
    medicineCount++;

    const medicineItem = document.createElement('div');
    medicineItem.className = 'medicine-item';
    medicineItem.dataset.index = newIndex;
    medicineItem.innerHTML = `
        <button type="button" class="btn btn-sm btn-danger btn-remove" onclick="removeMedicine(${newIndex})">
            Hapus
        </button>

        <div class="mb-3">
            <label class="form-label">Pilih Obat</label>
            <select class="form-select medicine-select" name="items[${newIndex}][medicine_id]" onchange="updateMedicineInfo(${newIndex})" required>
                ${getMedicineSelectOptions()}
            </select>
        </div>

        <input type="hidden" name="items[${newIndex}][medicine_name]" class="medicine-name">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" step="0.01" class="form-control unit-price" name="items[${newIndex}][unit_price]" onchange="calculateSubtotal(${newIndex})" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control quantity" name="items[${newIndex}][quantity]" value="1" onchange="calculateSubtotal(${newIndex})" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Subtotal</label>
                <div class="form-control-plaintext fw-bold subtotal">
                    Rp 0
                </div>
            </div>
        </div>
    `;

    container.appendChild(medicineItem);
}

function removeMedicine(index) {
    const item = document.querySelector(`[data-index="${index}"]`);
    if (item) {
        item.remove();
        calculateTotal();
    }
}

function calculateSubtotal(index) {
    const item = document.querySelector(`[data-index="${index}"]`);
    const unitPrice = parseFloat(item.querySelector('.unit-price').value) || 0;
    const quantity = parseFloat(item.querySelector('.quantity').value) || 0;
    const subtotal = unitPrice * quantity;

    item.querySelector('.subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID', {minimumFractionDigits: 2})}`;

    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.medicine-item').forEach((item, index) => {
        const unitPrice = parseFloat(item.querySelector('.unit-price').value) || 0;
        const quantity = parseFloat(item.querySelector('.quantity').value) || 0;
        total += unitPrice * quantity;
    });

    document.querySelector('.total-price').textContent = `Rp ${total.toLocaleString('id-ID', {minimumFractionDigits: 2})}`;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateTotal();
});
</script>
@endsection
