# Aplikasi Resep Obat (Medication Prescribing Web Application)

Aplikasi web Laravel 10+ untuk manajemen resep obat dengan fitur pemeriksaan pasien, pembuatan resep, dan pembayaran.

## Fitur Utama

- **Manajemen Pasien**: Dokter dapat membuat, mengedit, dan mengelola data pasien
- **Pemeriksaan Medis**: Dokter dapat mencatat hasil pemeriksaan dengan tanda-tanda vital lengkap
- **Manajemen Resep**: Dokter dapat membuat resep dengan pilihan obat dari API eksternal
- **Integrasi API Eksternal**: Integrasi dengan API pihak ketiga untuk mendapatkan daftar obat dan harga
- **Sistem Pembayaran**: Farmasis dapat memproses pembayaran resep
- **PDF Receipt**: Pembuatan kwitansi pembayaran dalam format PDF
- **Audit Logging**: Pencatatan semua perubahan data untuk keperluan audit
- **Role-Based Access Control**: Kontrol akses berbasis peran (Dokter, Farmasis)
- **Authorization Policies**: Policy-based authorization untuk perlindungan data

## Persyaratan Sistem

- PHP 8.2+
- Laravel 10+
- MySQL 8.0+
- Composer
- Node.js (untuk asset compilation)

## Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd example-app
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=medication_app
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Konfigurasi Medicine API
Edit file `.env` dan tambahkan credentials API:
```
MED_API_EMAIL=your_email@example.com
MED_API_PASSWORD=your_password
```

### 5. Migration & Seeding
```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets
```bash
npm run build
# atau untuk development:
npm run dev
```

### 7. Jalankan Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Akun Default (Setelah Seeding)

### Dokter
- **Email**: doctor@example.com
- **Password**: password
- **Role**: Doctor

### Farmasis
- **Email**: pharmacist@example.com
- **Password**: password
- **Role**: Pharmacist

## Struktur Database

### Tabel Users
- Menyimpan informasi pengguna (dokter dan farmasis)
- Role: doctor, pharmacist

### Tabel Patients
- Menyimpan data pasien dengan informasi pribadi
- Field: name, date_of_birth, gender

### Tabel Examinations
- Menyimpan hasil pemeriksaan pasien
- Field: patient_id, doctor_id, examined_at, tanda-tanda vital, notes, attachment_path

### Tabel Prescriptions
- Menyimpan data resep obat
- Field: examination_id, status (draft/paid), total_price

### Tabel Prescription Items
- Menyimpan detail obat dalam resep
- Field: prescription_id, medicine_id, medicine_name, unit_price, quantity, subtotal

### Tabel Payments
- Menyimpan data pembayaran resep
- Field: prescription_id, pharmacist_id, paid_at, total_amount

### Tabel Audit Logs
- Menyimpan log semua perubahan data untuk keperluan audit
- Field: user_id, action, model, model_id, old_values, new_values, created_at

## Alur Kerja

### 1. Dokter - Membuat Pemeriksaan
```
Dashboard → Pasien → Detail Pasien → Tambah Pemeriksaan
```
- Isi data pemeriksaan termasuk tanda-tanda vital
- Upload lampiran (opsional)
- Simpan pemeriksaan

### 2. Dokter - Membuat Resep
```
Detail Pasien → Riwayat Pemeriksaan → Buat Resep
```
- Pilih obat dari daftar API
- Atur harga satuan dan jumlah
- Sistem otomatis menghitung subtotal dan total
- Simpan resep dengan status "draft"

### 3. Dokter - Edit Resep
```
Dashboard/Pasien → Lihat Resep → Edit Resep
```
- Edit hanya resep dengan status "draft"
- Tambah, ubah, atau hapus item obat
- Sistem otomatis menghitung ulang total

### 4. Farmasis - Kelola Resep
```
Dashboard → Resep Menunggu Pembayaran
```
- Lihat daftar resep yang belum dibayar
- Klik "Lihat Detail" untuk melihat detail resep

### 5. Farmasis - Proses Pembayaran
```
Detail Resep → Proses Pembayaran
```
- Konfirmasi pembayaran
- Status resep berubah dari "draft" menjadi "paid"
- Buat kwitansi PDF

### 6. Unduh Kwitansi
```
Detail Resep (Terbayar) → Unduh Kwitansi
```
- Unduh kwitansi dalam format PDF
- Berisi informasi pasien, dokter, farmasis, dan detail obat

## API Eksternal

### Authentikasi
```
POST /api/v1/auth
Body: {
  "email": "...",
  "password": "..."
}
Response: {
  "data": {
    "access_token": "...",
    "expires_in": 3600
  }
}
```

### Daftar Obat
```
GET /api/v1/medicines
Header: Authorization: Bearer {token}
Response: {
  "data": [
    {
      "id": "uuid",
      "name": "Nama Obat"
    }
  ]
}
```

### Harga Obat
```
GET /api/v1/medicines/{medicineId}/prices
Header: Authorization: Bearer {token}
Response: {
  "data": [
    {
      "id": "uuid",
      "price": 10000,
      "start_date": "2024-01-01",
      "end_date": "2024-12-31"
    }
  ]
}
```

## Fitur Keamanan

### Authorization Policies
- Dokter hanya bisa melihat resep yang mereka buat
- Farmasis hanya bisa melihat pembayaran yang mereka proses
- Resep tidak bisa diubah setelah status berubah menjadi "paid"

### Validasi Input
- Semua input divalidasi menggunakan FormRequest
- Validasi dilakukan di backend untuk keamanan

### Audit Logging
- Setiap perubahan data dicatat dalam tabel audit_logs
- Mencatat siapa, kapan, apa yang berubah

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/        # Semua controller
│   ├── Middleware/         # Custom middleware (CheckUserRole)
│   └── Requests/           # FormRequest validation
├── Models/                 # Eloquent models
├── Policies/               # Authorization policies
├── Services/               # Business logic services
└── Providers/              # Service providers

database/
├── migrations/             # Database migrations
├── factories/              # Model factories
└── seeders/                # Database seeders

resources/views/
├── layouts/                # Layout templates
├── doctor/                 # Doctor views
├── pharmacist/             # Pharmacist views
└── pdf/                    # PDF templates

routes/
└── web.php                 # Web routes
```

## Teknologi yang Digunakan

- **Framework**: Laravel 10
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Blade Template
- **PDF Generation**: barryvdh/laravel-dompdf
- **HTTP Client**: Laravel HTTP Client
- **Cache**: Laravel Cache (untuk API token)
- **Authentication**: Laravel Breeze/Fortify

## Best Practices

✅ Clean Architecture dengan Service Layer & Repository Pattern
✅ PSR-12 Code Style
✅ Eloquent Relationships
✅ Model Factories & Seeders
✅ FormRequest Validation
✅ Authorization Policies
✅ Audit Logging
✅ API Integration dengan Token Caching
✅ Responsive UI dengan Bootstrap
✅ RESTful Routing

## Troubleshooting

### API Token Tidak Valid
- Pastikan credentials di `.env` sudah benar
- Cek koneksi ke API eksternal
- Clear cache: `php artisan cache:clear`

### Migrasi Gagal
- Pastikan database sudah dibuat
- Run migrations: `php artisan migrate:fresh --seed`

### Permission Denied saat Upload
- Pastikan folder `storage/app/public` writable
- Run: `php artisan storage:link`

### View tidak ditemukan
- Clear view cache: `php artisan view:clear`
- Pastikan file view sudah dibuat di `resources/views/`

## Dokumentasi API

Untuk dokumentasi lengkap API eksternal, hubungi tim development.

## License

MIT License

## Support

Untuk pertanyaan atau bantuan, hubungi admin.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
