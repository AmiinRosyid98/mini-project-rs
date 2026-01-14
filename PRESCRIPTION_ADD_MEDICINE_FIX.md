# 💊 Add Medicine Dynamic Fix

## 🔧 Problem
Ketika klik "Tambah Obat Lainnya" di halaman edit prescription, dropdown obat tidak ter-populate dengan daftar obat yang tersedia:

```
ISSUE: @foreach($medicines as $medicine) tidak bekerja di inline JavaScript
CAUSE: Blade syntax tidak bisa di-compile di dalam string template literal
```

---

## ✅ Solution Implemented

### Root Cause
File `create.blade.php` dan `edit.blade.php` menggunakan `@foreach()` di dalam JavaScript string template literal:

```javascript
// BROKEN - Blade tidak ter-compile di sini!
medicineItem.innerHTML = `
    <select>
        @foreach($medicines as $medicine)  <!-- Not compiled! -->
            <option value="{{ $medicine['id'] }}">{{ $medicine['name'] }}</option>
        @endforeach
    </select>
`;
```

### Solution
**Pass `$medicines` array sebagai global JavaScript variable** menggunakan `json_encode()`:

```javascript
// FIXED - Data passed as JavaScript variable
const medicinesData = {!! json_encode($medicines) !!};

function getMedicineSelectOptions() {
    let options = '<option value="">-- Pilih Obat --</option>';
    medicinesData.forEach(medicine => {
        options += `<option value="${medicine.id}" data-name="${medicine.name}">${medicine.name}</option>`;
    });
    return options;
}

// Gunakan dalam addMedicine()
medicineItem.innerHTML = `
    <select required>
        ${getMedicineSelectOptions()}
    </select>
`;
```

---

## 📝 Files Updated

### 1. `resources/views/doctor/prescriptions/create.blade.php`
```blade
<script>
// BARU: Global medicines data
const medicinesData = {!! json_encode($medicines) !!};
let medicineCount = 1;

// BARU: Function untuk generate select options
function getMedicineSelectOptions() {
    let options = '<option value="">-- Pilih Obat --</option>';
    medicinesData.forEach(medicine => {
        options += `<option value="${medicine.id}" data-name="${medicine.name}">${medicine.name}</option>`;
    });
    return options;
}

// UPDATED: Gunakan function di atas
function addMedicine() {
    // ...
    medicineItem.innerHTML = `
        <select ... required>
            ${getMedicineSelectOptions()}  <!-- ← Sekarang bekerja! -->
        </select>
    `;
}
</script>
```

### 2. `resources/views/doctor/prescriptions/edit.blade.php`
Sama dengan file create, dengan tambahan:
```javascript
let medicineCount = {{ count($prescription->items) }};  // Set ke jumlah items existing
```

---

## 🎯 How It Works

```
Page Load (Blade Template Rendered)
    ↓
{!! json_encode($medicines) !!} → Generates JavaScript array
    ↓
const medicinesData = [
    { "id": "1", "name": "Paracetamol 500mg", ... },
    { "id": "2", "name": "Ibuprofen 400mg", ... },
    ...
]
    ↓
User click "Tambah Obat Lainnya"
    ↓
addMedicine() called
    ↓
getMedicineSelectOptions() loops through medicinesData
    ↓
Creates valid <option> elements
    ↓
medecineItem.innerHTML populated with valid HTML
    ↓
New medicine row appears dengan dropdown terisi! ✅
```

---

## ✨ Key Changes

| Aspek | Before | After |
|-------|--------|-------|
| **Data Access** | Blade `@foreach` in JS string | Global `medicinesData` array |
| **Options Generation** | Static Blade loop | Dynamic `getMedicineSelectOptions()` |
| **Flexibility** | Fixed, can't add rows dynamically | Dynamic, fully functional |
| **Compilation** | Blade tries to compile in JS (fails) | Blade compiles to array, JS uses it |

---

## 🧪 Test Sekarang

### Test 1: Create Prescription
```
1. Login sebagai doctor
2. Go to patient detail page
3. Click "Buat Resep" / "Tambah Pemeriksaan"
4. Di halaman create prescription:
   - Pilih obat dari dropdown
   - Click "+ Tambah Obat Lainnya"
   - Dropdown kedua harus ter-populate ✅
   - Harga automatic updated ✅
```

### Test 2: Edit Prescription
```
1. Go to /doctor/prescriptions/1/edit
2. Existing medicines sudah tampil
3. Click "+ Tambah Obat Lainnya"
4. Dropdown obat harus ter-populated ✅
5. Total harga updated correctly ✅
```

---

## 🔍 Browser Console Check

Buka browser developer tools (F12), pergi ke Console dan cek:

```javascript
// Check if medicinesData exists
console.log(medicinesData);
// Output: Array(10) [ {...}, {...}, ... ]

// Check if function works
console.log(getMedicineSelectOptions());
// Output: <option value="">-- Pilih Obat --</option>
//         <option value="1" data-name="Paracetamol 500mg">Paracetamol 500mg</option>
//         ...
```

---

## 📋 Technical Details

### `json_encode()` di Blade
```blade
{!! json_encode($medicines) !!}}
```

- `json_encode()`: Convert PHP array to JSON string
- `{!! ... !!}`: Raw output (not escaped) di Blade

### Dynamic Options Generation
```javascript
medicinesData.forEach(medicine => {
    options += `<option value="${medicine.id}" data-name="${medicine.name}">
        ${medicine.name}
    </option>`;
});
```

- Loop through array
- Build HTML string
- Return sebagai string untuk dimasukkan ke `innerHTML`

---

## ✅ Benefits

✅ **Dynamic Adding of Medicines**
- Can add unlimited rows
- All dropdowns properly populated

✅ **Real-time Calculation**
- Subtotal automatic calculated
- Total price updated instantly

✅ **No Blade Limitations**
- JavaScript fully controls DOM
- Blade kompiles once, JavaScript manages updates

✅ **Consistent Data**
- Same medicines data used everywhere
- No hardcoding or duplication

---

## 🎨 Future Enhancements

**Optional: Pre-fill price ketika select medicine**
```javascript
function updateMedicineInfo(index) {
    const select = document.querySelector(`[name="items[${index}][medicine_id]"]`);
    const medicineId = select.value;
    
    // Find medicine in array
    const medicine = medicinesData.find(m => m.id === medicineId);
    
    // Auto-fill price (optional)
    if (medicine) {
        const priceInput = document.querySelector(`[name="items[${index}][unit_price]"]`);
        // priceInput.value = medicine.default_price; // If available
    }
}
```

---

**Status:** ✅ Fixed  
**Date:** January 12, 2026  
**Issue:** Cannot add medicines dynamically on edit page  
**Solution:** Use `json_encode()` to pass medicines data to JavaScript globally
