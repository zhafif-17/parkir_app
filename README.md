# Sistem Informasi Manajemen Parkir Kendaraan

Aplikasi web manajemen parkir kendaraan berbasis **CodeIgniter 3** dan **MySQL**, dibangun dengan
pola **MVC**, autentikasi berbasis **session**, **password hashing**, dan pembatasan hak akses
berbasis **role** (administrator & petugas) yang diterapkan di sisi backend.

---

## 1. Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP 7.x/8.x + CodeIgniter 3 |
| Database | MySQL / MariaDB |
| Frontend | Bootstrap 5, Font Awesome, Chart.js (via CDN) |
| Arsitektur | Model-View-Controller (MVC) |
| Akses Database | CodeIgniter Query Builder (parameterized, aman dari SQL Injection) |
| Autentikasi | Session (`$this->session`), password hash `bcrypt` |

---

## 2. Struktur Folder Proyek

```
parkir_app/
├── application/                  # Folder aplikasi CodeIgniter (yang Anda dapatkan di sini)
│   ├── config/                   # config.php, database.php, autoload.php, routes.php
│   ├── core/                     # MY_Controller.php (auth & role guard)
│   ├── controllers/              # Auth, Dashboard, Users, Vehicle_types, Vehicle_in,
│   │                              # Vehicle_out, Transactions, Reports, Audit_log
│   ├── models/                   # User_model, Vehicle_type_model, Transaction_model,
│   │                              # Payment_model, Setting_model, Activity_log_model, Login_log_model
│   ├── views/                    # Seluruh tampilan (Bootstrap + PHP native templating)
│   └── helpers/                  # parking_helper.php (perhitungan durasi & biaya)
├── database/
│   └── schema.sql                # DDL seluruh tabel + data awal (seed)
├── docs/
│   ├── ERD.md                    # Entity Relationship Diagram (Mermaid) + penjelasan relasi
│   └── TESTING.md                # 35 skenario pengujian (≥ 20 disyaratkan)
└── README.md                     # Berkas ini
```

> **Penting**: folder `application/` di atas **belum termasuk folder inti CodeIgniter 3**
> (`system/` dan `index.php` di root). Ikuti langkah instalasi di bawah untuk melengkapinya.

---

## 3. Langkah Instalasi

### a. Unduh CodeIgniter 3 (framework inti)
1. Unduh CodeIgniter 3 dari repositori resmi: `https://github.com/bcit-ci/CodeIgniter` (branch/tag `3.x`, mis. `3.1.13`).
2. Ekstrak, lalu salin folder `system/` dan file `index.php` dari hasil unduhan ke dalam folder proyek ini
   (sejajar dengan folder `application/` yang sudah disediakan — **timpa** folder `application/` bawaan
   CodeIgniter dengan folder `application/` dari proyek ini).

Struktur akhir harus menjadi:
```
parkir_app/
├── system/            <- dari CodeIgniter 3
├── index.php          <- dari CodeIgniter 3
├── application/        <- dari proyek ini
├── database/
├── docs/
└── README.md
```

### b. Siapkan Database
1. Buat database MySQL (otomatis dibuat oleh script) dan jalankan:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   atau impor `database/schema.sql` melalui phpMyAdmin.
2. Script ini membuat database `parkir_db`, seluruh tabel, serta data awal:
   - Akun `admin` / `admin123` (role administrator)
   - Akun `petugas` / `petugas123` (role petugas)
   - Jenis kendaraan **Motor** (Rp2.000 jam pertama, Rp1.000/jam berikutnya)
   - Jenis kendaraan **Mobil** (Rp5.000 jam pertama, Rp2.000/jam berikutnya)
   - Kapasitas parkir: **10 kendaraan**

### c. Konfigurasi Aplikasi
1. Buka `application/config/database.php`, sesuaikan `hostname`, `username`, `password` sesuai server MySQL Anda.
2. Buka `application/config/config.php`, sesuaikan `base_url` dengan URL instalasi Anda, contoh:
   ```php
   $config['base_url'] = 'http://localhost/parkir_app/';
   ```
3. **Wajib untuk produksi**: ganti nilai `$config['encryption_key']` di `config.php` dengan string acak 32 karakter. Contoh format:
   ```php
   $config['encryption_key'] = 'R7mQ2vL9xA4kP8nC3tH6wB1yD5sF0zJ2';
   ```
   Jangan gunakan contoh ini di produksi. Buat string acak baru untuk instalasi Anda.
4. Pastikan ekstensi PHP `mysqli` aktif dan `password_hash()`/`password_verify()` tersedia (PHP ≥ 5.5).

### d. Jalankan Aplikasi
- Menggunakan XAMPP/Laragon: letakkan folder proyek di `htdocs`/`www`, lalu akses
  `http://localhost/parkir_app/` melalui browser.
- Login menggunakan salah satu akun default di atas.

---

## 4. Ringkasan Fitur per Role

### Administrator
- Login/logout, dashboard ringkasan + grafik pendapatan (Chart.js, dapat difilter periode).
- CRUD akun petugas (`/users`), termasuk aktif/nonaktifkan akun.
- CRUD jenis kendaraan & tarif (`/vehicle-types`), termasuk aktif/nonaktifkan jenis kendaraan.
- Melihat **seluruh** transaksi semua petugas (`/transactions`) dengan filter nomor polisi/tanggal/jenis.
- Laporan harian/bulanan/kustom, rekap per jenis kendaraan, dan export CSV (`/reports`).
- Melihat audit log aktivitas sistem & riwayat login/logout (`/audit-log`).

### Petugas Parkir
- Login/logout, dashboard operasional (kapasitas, kendaraan aktif, pendapatan hari ini).
- Mencatat kendaraan masuk (`/vehicle-in`) dengan validasi kapasitas & nomor polisi ganda.
- Mencari & memproses kendaraan keluar + pembayaran (`/vehicle-out`), dengan perhitungan
  durasi & biaya otomatis, validasi kecukupan pembayaran, perhitungan kembalian, dan cetak bukti.
- Melihat riwayat transaksi **miliknya sendiri** (`/transactions`).

Seluruh pembatasan di atas diterapkan di **backend** melalui `MY_Controller::require_admin()` /
`require_petugas()` / `require_login()` — bukan hanya menyembunyikan menu di tampilan.

---

## 5. Aturan Bisnis yang Diimplementasikan

| # | Aturan | Implementasi |
|---|---|---|
| 1-2 | Kapasitas maksimal 10, kendaraan tidak bisa masuk jika penuh | `Setting_model::get_capacity()` + pengecekan di `Vehicle_in::store()` |
| 3 | Satu nomor polisi tidak boleh punya 2 transaksi aktif | `Transaction_model::has_active_transaction()` |
| 4-5 | Durasi minimal 1 jam, dibulatkan ke atas | `calculate_duration_hours()` di `parking_helper.php` |
| 6-7 | Tarif diambil dari master & disimpan sebagai snapshot | `rate_first_hour`/`rate_next_hour` disalin ke `parking_transactions` saat kendaraan masuk |
| 8 | Kendaraan hanya keluar jika ada transaksi aktif | `Vehicle_out::process()`/`pay()` mengecek `status='active'` |
| 9-10 | Pembayaran ≥ total biaya, tidak selesai jika kurang | Validasi di `Vehicle_out::pay()` sebelum `close_transaction()` |
| 11 | Transaksi selesai tidak diproses ulang | Guard `WHERE status='active'` pada `close_transaction()` + pengecekan status di controller |
| 12 | Durasi mendukung pergantian tanggal | `DateTime`/`DateInterval` menghitung selisih absolut, bukan selisih tanggal kalender |

---

## 6. Database

Lihat `database/schema.sql` untuk DDL lengkap dan `docs/ERD.md` untuk diagram ER (format Mermaid),
daftar primary key/foreign key, dan penjelasan kardinalitas relasi antar tabel.

## 7. Pengujian

Lihat `docs/TESTING.md` untuk 35 skenario pengujian (melebihi minimum 20 yang disyaratkan),
mencakup seluruh kategori: autentikasi & otorisasi, validasi input, kendaraan masuk/keluar,
kapasitas penuh, perhitungan tarif, pergantian hari, pembayaran kurang/cukup, perubahan tarif,
riwayat transaksi, laporan & export, audit log, dan pencegahan transaksi ganda/ganda-proses.

---

## 8. Catatan Keamanan

- Password disimpan dengan `password_hash()` (bcrypt), diverifikasi dengan `password_verify()`.
- Seluruh query database menggunakan CodeIgniter Query Builder (parameterized) — aman dari SQL Injection.
- CSRF protection diaktifkan (`$config['csrf_protection'] = TRUE`) dan seluruh form menggunakan `form_open()`
  agar token CSRF otomatis disisipkan.
- Pesan kegagalan login digeneralisasi untuk mencegah *username enumeration*.
- Setiap percobaan akses tanpa hak (403) maupun login gagal tercatat di `activity_logs`.
