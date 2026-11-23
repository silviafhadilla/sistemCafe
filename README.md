# Kopi Senja — Backend & Dashboard Kasir (Laravel)

Repositori/proyek ini merupakan bagian **backend API dan dashboard kasir** dari sistem pemesanan serta manajemen kafe **Kopi Senja**. Proyek ini dibangun menggunakan **Laravel** untuk menangani autentikasi token API (Sanctum), pengelolaan menu, pemrosesan pesanan pelanggan, manajemen akun & permintaan reset password pelanggan, serta tampilan dashboard kasir berbasis Blade.

> **Status Pengembangan Saat Ini**: Backend Laravel dan antarmuka kasir sudah dikembangkan untuk alur utama operasional kafe, sementara aplikasi mobile pelanggan (`kopi-senja-pelanggan`) baru teruji/dapat diakses melalui **browser** (belum selesai di-deploy/dijalankan penuh sebagai APK di perangkat HP Android).

---

## Ringkasan Arsitektur Sistem

Sistem **Kopi Senja** terbagi menjadi dua sisi utama yang saling terhubung melalui REST API:

1. **Backend & Dashboard Kasir (`aplikasi-cafe` — Laravel)**
   - Menyediakan endpoint API untuk pelanggan (autentikasi, daftar menu, pembuatan & riwayat pesanan, serta alur lupa password).
   - Menyediakan halaman/dashboard kasir untuk memantau pesanan masuk, mengelola status pesanan/menu, serta menangani permintaan reset password pelanggan.
   - Menggunakan basis data relasional **MySQL / MariaDB** (seperti `db_kafe`).

2. **Aplikasi Pelanggan (`kopi-senja-pelanggan` — Ionic React + Capacitor)**
   - Antarmuka *self-service* pelanggan untuk memilih meja, memilih metode pembayaran (`Tunai` atau `QRIS`), mengatur jumlah menu, melihat ringkasan biaya (subtotal, service 5%, pajak 10%), membuka struk per pesanan, dan logout.
   - Saat ini baru dijalankan dan diuji lewat **browser**; proses pembungkusan APK lewat Capacitor & Android Studio masih dalam tahap penyiapan/pengujian.

---

## Fitur Utama di Sisi Laravel

### 1. Autentikasi & Manajemen Sesi Pelanggan
- Login pelanggan melalui API untuk mendapatkan token autentikasi (Bearer token).
- Logout pelanggan melalui endpoint API untuk mencabut/mengakhiri token aktif serta membersihkan sesi di sisi klien.

### 2. Alur Lupa Password & Reset oleh Kasir
- Pelanggan dapat mengajukan permintaan lupa password dari sisi aplikasi pelanggan.
- Di sisi kasir/manajemen akun Laravel, permintaan ini dapat ditindaklanjuti dengan menghasilkan password acak 8 karakter (`Str::random(8)`).
- Password sementara disimpan pada kolom `temp_password` dan status wajib ganti password (`must_change_password`) diaktifkan agar transparan bagi kasir maupun pelanggan sampai password diperbarui.

### 3. Katalog Menu & Pemesanan
- Menyediakan data daftar menu beserta informasi harga dan status ketersediaan (termasuk penanganan menu yang habis agar tidak dipesan).
- Memproses pembuatan pesanan baru (nomor meja, metode pembayaran `Tunai` atau `QRIS`, item menu & jumlah) serta menghitung komponen biaya (`subtotal`, `service`, `pajak`, dan `total`).
- Menyediakan riwayat pesanan pelanggan beserta status pesanan (misalnya `Baru`, `Diproses`, dan status lainnya).

### 4. Dashboard Kasir
- Antarmuka kasir untuk memantau pesanan masuk, memperbarui status transaksi/operasional, dan membantu proses reset password akun pelanggan.

---

## Prasyarat Sistem (Environment)

Sebelum menjalankan proyek Laravel ini di komputer lokal (Windows), pastikan sudah terpasang:

- **PHP** (sesuai kebutuhan versi Laravel yang digunakan) dan **Composer**.
- **MySQL / MariaDB** (misalnya melalui **XAMPP**), lengkap dengan **phpMyAdmin** jika ingin memantau tabel secara visual.
- **Git** (opsional, untuk *version control* dan *push* ke GitHub).
- **Web Browser** (untuk mengakses aplikasi web/dashboard kasir dan menguji API/frontend berbasis browser).

---

## Panduan Instalasi & Menjalankan Proyek Laravel

### Langkah 1: Masuk ke Folder Proyek Laravel
Buka terminal (PowerShell / CMD / Git Bash) dan arahkan ke folder `aplikasi-cafe`:

```bash
cd C:\Users\silvia fhadilla\Documents\UKK\aplikasi-cafe