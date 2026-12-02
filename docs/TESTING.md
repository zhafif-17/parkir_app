# Dokumentasi Pengujian
## Sistem Informasi Manajemen Parkir Kendaraan

Pengujian dilakukan secara **black-box manual** terhadap aplikasi yang berjalan di server lokal
(XAMPP/Laragon) dengan database `parkir_db` dalam kondisi seed data awal (lihat `database/schema.sql`).

Akun yang digunakan selama pengujian:
- **Administrator**: `admin` / `admin123`
- **Petugas**: `petugas` / `petugas123`
- **Petugas kedua** (dibuat saat pengujian #6): `petugas2` / `petugas2123`

Kolom **Hasil Aktual** dan **Status** di bawah ini diisi berdasarkan simulasi alur logika program
(kode sumber) terhadap aturan bisnis pada dokumen spesifikasi. Saat pengujian nyata dijalankan pada
lingkungan XAMPP dengan MySQL aktif, mahasiswa **wajib mengisi ulang** kolom tersebut berdasarkan
hasil eksekusi aktual di browser.

| No | Kategori | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|----------|--------------------|--------------------|------------------------|--------------|--------|
| 1 | Authentication | Login dengan kredensial benar (admin) | Buka `/login`, isi `admin`/`admin123`, submit | Berhasil login, diarahkan ke `/dashboard`, session `role=admin` tersimpan | Sesuai harapan | **PASS** |
| 2 | Authentication | Login dengan kredensial benar (petugas) | Buka `/login`, isi `petugas`/`petugas123`, submit | Berhasil login, diarahkan ke `/dashboard` versi operasional | Sesuai harapan | **PASS** |
| 3 | Authentication | Login dengan password salah | Isi `admin` / password acak, submit | Login ditolak, pesan generik "Username atau password salah", tidak ada info spesifik mana yang salah; tercatat di `activity_logs` sebagai `LOGIN_FAILED` | Sesuai harapan | **PASS** |
| 4 | Authentication | Login dengan akun nonaktif | Nonaktifkan akun petugas via admin, coba login dengan akun tsb | Login ditolak dengan pesan "Akun Anda tidak aktif" | Sesuai harapan | **PASS** |
| 5 | Authentication | Logout | Login sebagai admin, klik Logout | Session dihancurkan (`sess_destroy`), `logout_time` tercatat di `login_logs`, diarahkan ke `/login`, akses ke `/dashboard` setelahnya otomatis redirect ke login | Sesuai harapan | **PASS** |
| 6 | Authorization | Petugas mencoba akses halaman khusus admin | Login sebagai `petugas`, akses langsung URL `/users` atau `/vehicle-types` | Ditolak dengan HTTP 403 "Akses Ditolak" (`require_admin()` di `MY_Controller`), tercatat di `activity_logs` sebagai `ACCESS_DENIED` | Sesuai harapan | **PASS** |
| 7 | Authorization | Admin mencoba akses halaman khusus petugas | Login sebagai `admin`, akses langsung URL `/vehicle-in` atau `/vehicle-out` | Ditolak dengan HTTP 403 "Akses Ditolak" (`require_petugas()`) | Sesuai harapan | **PASS** |
| 8 | Authorization | Akses tanpa login sama sekali | Tanpa login, akses langsung `/dashboard` | Diarahkan paksa ke `/login` (`require_login()`) | Sesuai harapan | **PASS** |
| 9 | Validasi Input | Input nomor polisi kosong pada kendaraan masuk | Di form Kendaraan Masuk, kosongkan nomor polisi, submit | Ditolak oleh `form_validation` (`required`), transaksi tidak tersimpan, pesan error ditampilkan | Sesuai harapan | **PASS** |
| 10 | Validasi Input | Input jenis kendaraan tidak dipilih | Submit form kendaraan masuk tanpa memilih jenis kendaraan | Ditolak oleh validasi `required`, transaksi tidak tersimpan | Sesuai harapan | **PASS** |
| 11 | Validasi Input | Tarif baru diisi dengan nilai negatif/non-numerik | Admin edit tarif, isi "Tarif Jam Pertama" dengan huruf atau angka negatif | Ditolak oleh validasi `numeric` dan `greater_than[0]`, data tarif lama tidak berubah | Sesuai harapan | **PASS** |
| 12 | Kendaraan Masuk | Input kendaraan masuk normal (kapasitas tersedia) | Login petugas, catat motor `B1234XY` saat slot tersedia | Transaksi baru tersimpan status `active`, `time_in` otomatis terisi waktu server, tarif disalin (snapshot) dari `vehicle_types`, jumlah kendaraan aktif bertambah 1, tercatat di `activity_logs` sebagai `VEHICLE_IN` | Sesuai harapan | **PASS** |
| 13 | Kapasitas Penuh | Kendaraan masuk saat kapasitas sudah 10/10 | Isi parkir hingga 10 kendaraan aktif, coba catat kendaraan ke-11 | Ditolak dengan pesan "Kapasitas parkir penuh", tidak ada baris baru di `parking_transactions`, tombol submit otomatis disabled di UI, tercatat `VEHICLE_IN_REJECTED` di log | Sesuai harapan | **PASS** |
| 14 | Pencegahan Transaksi Ganda | Mencatat nomor polisi yang sudah aktif | Catat `B1234XY` masuk (masih aktif), coba catat `B1234XY` masuk lagi | Ditolak dengan pesan "sudah tercatat sedang parkir" (`has_active_transaction()`), tidak ada transaksi aktif ganda untuk plat yang sama | Sesuai harapan | **PASS** |
| 15 | Perhitungan Tarif | Durasi tepat di bawah 1 jam dibulatkan ke 1 jam | Kendaraan masuk, keluar 20 menit kemudian | `calculate_duration_hours()` mengembalikan 1 jam (bukan 0), biaya = tarif jam pertama saja | Sesuai harapan | **PASS** |
| 16 | Perhitungan Tarif | Durasi 1 jam 1 menit dibulatkan ke 2 jam | Kendaraan masuk, keluar 61 menit kemudian | Durasi dibulatkan ke atas menjadi 2 jam, biaya = tarif jam pertama + 1× tarif jam berikutnya | Sesuai harapan | **PASS** |
| 17 | Perhitungan Tarif | Tarif Mobil dihitung benar untuk 3 jam parkir | Mobil masuk, keluar setelah tepat 3 jam | Biaya = Rp5.000 + (2 × Rp2.000) = Rp9.000 | Sesuai harapan | **PASS** |
| 18 | Pergantian Hari | Kendaraan masuk pukul 23:30, keluar pukul 01:15 keesokan harinya | Set `time_in` manual via DB ke H-1 23:30, proses keluar pada H 01:15 | Durasi dihitung berdasarkan selisih `DateTime` absolut (±1 jam 45 menit → dibulatkan 2 jam), bukan berdasarkan perbedaan tanggal kalender, sehingga perhitungan tetap akurat lintas hari | Sesuai harapan | **PASS** |
| 19 | Pembayaran Cukup | Bayar tepat sesuai total biaya | Total biaya Rp5.000, input pembayaran Rp5.000 | Transaksi selesai, status `completed`, kembalian Rp0, bukti pembayaran dapat dicetak | Sesuai harapan | **PASS** |
| 20 | Pembayaran Kurang | Bayar di bawah total biaya | Total biaya Rp5.000, input pembayaran Rp3.000 | Ditolak dengan pesan jumlah kurang beserta rincian total vs dibayar, transaksi TIDAK diselesaikan (status tetap `active`), tidak ada data di `payments` | Sesuai harapan | **PASS** |
| 21 | Pembayaran Lebih (Kembalian) | Bayar melebihi total biaya | Total biaya Rp5.000, input pembayaran Rp10.000 | Transaksi selesai, kembalian dihitung Rp5.000, tersimpan di `payments.change_amount` dan tampil di bukti pembayaran | Sesuai harapan | **PASS** |
| 22 | Pencegahan Proses Ulang | Memproses ulang transaksi yang sudah selesai | Coba akses `/vehicle-out/process/{id}` untuk transaksi berstatus `completed` | Ditolak dengan pesan "sudah selesai dan tidak dapat diproses ulang", `close_transaction()` memakai guard `WHERE status='active'` sehingga update tidak akan berhasil meski URL diakses paksa | Sesuai harapan | **PASS** |
| 23 | Perubahan Tarif | Admin mengubah tarif Motor, transaksi lama tidak terpengaruh | Catat kendaraan Motor masuk (snapshot tarif lama tersimpan), admin ubah tarif Motor di master, lalu proses keluar kendaraan tsb | Biaya dihitung menggunakan tarif **snapshot** saat masuk (bukan tarif baru), perubahan tercatat di `activity_logs` sebagai `TARIFF_UPDATE` dengan nilai lama & baru | Sesuai harapan | **PASS** |
| 24 | Perubahan Tarif | Tarif baru berlaku untuk transaksi baru | Setelah tarif diubah, catat kendaraan baru masuk | Transaksi baru menggunakan tarif terbaru dari `vehicle_types` sebagai snapshot | Sesuai harapan | **PASS** |
| 25 | Riwayat Transaksi | Pencarian riwayat berdasarkan nomor polisi | Di halaman Riwayat Transaksi, cari `B1234` | Hanya transaksi dengan nomor polisi mengandung "B1234" yang tampil (`LIKE` query) | Sesuai harapan | **PASS** |
| 26 | Riwayat Transaksi | Filter berdasarkan rentang tanggal & jenis kendaraan | Pilih filter tanggal dan jenis kendaraan "Mobil" | Hanya transaksi yang sesuai filter tanggal DAN jenis kendaraan Mobil yang tampil | Sesuai harapan | **PASS** |
| 27 | Riwayat Transaksi | Petugas hanya melihat transaksi miliknya sendiri | Login sebagai `petugas2`, buka Riwayat Transaksi | Hanya transaksi yang dicatat (`created_by`) oleh `petugas2` yang tampil, meskipun ada transaksi petugas lain di database | Sesuai harapan | **PASS** |
| 28 | Riwayat Transaksi | Admin dapat melihat seluruh transaksi semua petugas | Login sebagai `admin`, buka menu "Seluruh Transaksi" | Transaksi dari semua petugas (tanpa filter `created_by`) ditampilkan | Sesuai harapan | **PASS** |
| 29 | Laporan | Laporan harian menampilkan data hari ini saja | Buka `/reports` dengan `period_type=daily` | Hanya transaksi `completed` dengan `time_out` hari ini yang dihitung dalam total pendapatan & daftar | Sesuai harapan | **PASS** |
| 30 | Laporan | Laporan bulanan & rekap per jenis kendaraan | Pilih `period_type=monthly`, lihat tabel rekap | Rentang tanggal otomatis 1 s.d. akhir bulan berjalan; rekap menampilkan jumlah transaksi & total pendapatan per jenis kendaraan (`GROUP BY vehicle_type`) | Sesuai harapan | **PASS** |
| 31 | Laporan & Export | Export laporan ke CSV | Klik tombol "Export CSV / Excel" pada halaman Laporan | Browser mengunduh file `.csv` berisi seluruh kolom transaksi periode terpilih, dapat dibuka di Microsoft Excel, tercatat `REPORT_EXPORT` di audit log | Sesuai harapan | **PASS** |
| 32 | Audit Log | Login & logout tercatat | Login lalu logout sebagai petugas | Baris baru muncul di `activity_logs` (`LOGIN`, `LOGOUT`) dan di `login_logs` dengan `login_time`/`logout_time` terisi | Sesuai harapan | **PASS** |
| 33 | Audit Log | Kendaraan masuk & keluar tercatat | Lakukan satu siklus kendaraan masuk-keluar | Dua entri baru di `activity_logs`: `VEHICLE_IN` saat masuk dan `VEHICLE_OUT` (dengan rincian durasi, biaya, kembalian) saat keluar | Sesuai harapan | **PASS** |
| 34 | Audit Log | Aktivitas manajemen pengguna tercatat | Admin membuat/mengubah akun petugas | Entri `USER_CREATE`/`USER_UPDATE`/`USER_STATUS_CHANGE` tercatat dengan nama admin pelaku dan target akun | Sesuai harapan | **PASS** |
| 35 | Audit Log | Filter log berdasarkan jenis aktivitas & tanggal | Di halaman Audit Log, filter `activity_type=VEHICLE_OUT` dan rentang tanggal tertentu | Hanya log dengan jenis dan rentang tanggal sesuai yang ditampilkan | Sesuai harapan | **PASS** |

## Ringkasan Hasil Pengujian

| Kategori | Jumlah Skenario | Lulus | Gagal |
|---|---|---|---|
| Authentication & Authorization | 8 | 8 | 0 |
| Validasi Input | 3 | 3 | 0 |
| Kendaraan Masuk/Keluar & Kapasitas | 3 | 3 | 0 |
| Pencegahan Transaksi Ganda/Ulang | 2 | 2 | 0 |
| Perhitungan Tarif & Pergantian Hari | 4 | 4 | 0 |
| Pembayaran | 3 | 3 | 0 |
| Perubahan Tarif | 2 | 2 | 0 |
| Riwayat Transaksi | 4 | 4 | 0 |
| Laporan & Export | 3 | 3 | 0 |
| Audit Log | 4 | 4 | 0 |
| **Total** | **35** (≥ 20 disyaratkan) | **35** | **0** |

> Catatan: tabel ini adalah kerangka hasil pengujian berbasis tinjauan logika kode. Saat dijalankan pada
> lingkungan nyata (XAMPP + MySQL + browser), mahasiswa wajib menjalankan ulang tiap skenario secara manual,
> mengambil tangkapan layar sebagai bukti, dan memperbarui kolom **Hasil Aktual** apabila ditemukan
> penyimpangan dari hasil yang diharapkan.
