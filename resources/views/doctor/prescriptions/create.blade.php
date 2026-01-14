@extends('layouts.app')

@section('title', 'Buat Resep')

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
        <h1 class="mb-4">Buat Resep Baru</h1>

        <div class="card mb-4">
            <div class="card-header bg-light">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Pasien:</strong> {{ $examination->patient->name }}<br>
                        <strong>Umur:</strong> {{ $examination->patient->age }} tahun
                    </div>
                    <div class="col-md-6 text-end">
                        <strong>Dokter:</strong> {{ $examination->doctor->name }}<br>
                        <strong>Tanggal Pemeriksaan:</strong> {{ $examination->examined_at->format('d-m-Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('doctor.prescriptions.store') }}" id="prescriptionForm">
            @csrf

            <input type="hidden" name="examination_id" value="{{ $examination->id }}">

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Daftar Obat</h5>
                </div>
                <div class="card-body">
                    <div id="medicinesContainer">
                        <div class="medicine-item" data-index="0">
                            <button type="button" class="btn btn-sm btn-danger btn-remove" onclick="removeMedicine(0)">
                                Hapus
                            </button>

                            <div class="mb-3">
                                <label class="form-label">Pilih Obat</label>
                                <select class="form-select medicine-select @error('items.0.medicine_id') is-invalid @enderror" name="items[0][medicine_id]" onchange="updateMedicineInfo(0)" required>
                                    <option value="">-- Pilih Obat --</option>
                                    @foreach($medicines as $medicine)
                                        <option value="{{ $medicine['id'] }}" data-name="{{ $medicine['name'] }}">
                                            {{ $medicine['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('items.0.medicine_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <input type="hidden" name="items[0][medicine_name]" class="medicine-name">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga Satuan (Rp)</label>
                                    <input type="number" step="0.01" class="form-control unit-price @error('items.0.unit_price') is-invalid @enderror" name="items[0][unit_price]" onchange="calculateSubtotal(0)" required>
                                    @error('items.0.unit_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" class="form-control quantity @error('items.0.quantity') is-invalid @enderror" name="items[0][quantity]" value="1" onchange="calculateSubtotal(0)" required>
                                    @error('items.0.quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                        </div>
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
                                    <strong class="total-price">Rp 0</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    Simpan Resep
                </button>
                <a href="{{ route('doctor.patients.show', $examination->patient) }}" class="btn btn-secondary btn-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Global medicines data
const medicinesData = {!! json_encode($medicines) !!};
let medicineCount = 1;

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
