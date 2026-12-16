# SatwaCare Clinic — Sistem Informasi Rekam Medis Klinik Hewan

Aplikasi web **Sistem Informasi Rekam Medis & Manajemen Klinik Hewan** berbasis **Laravel 12** dan **Tailwind CSS v4** dengan konsep antarmuka *Warm Clinical & Modern Vet*.

---

## Fitur Utama

### 1. Autentikasi & Manajemen Akun
- Login berbasis role (`admin`, `dokter`, `owner`) dengan proteksi middleware `auth` dan `role`.
- Fitur **Lupa Password & Reset Password** melalui email (SMTP / Log).
- Halaman **Pengaturan Akun** untuk setiap user (ubah nama, email, foto profil dengan preview langsung, serta ganti password).

### 2. Role Admin
- **Dashboard Admin:** Ringkasan jumlah pemilik, pasien, kunjungan hari ini, invoice belum lunas, kunjungan terbaru, serta jadwal kontrol/vaksinasi mendatang.
- **Data Pemilik & Pasien:** CRUD lengkap dengan penomoran rekam medis otomatis (`RM-0001`, dst.), pencarian, pagination, dan modal tambah pemilik cepat dari form tambah pasien.
- **Data Kunjungan:** Pendaftaran kunjungan pasien ke dokter hewan yang bertugas dengan filter status pemeriksaan.
- **Manajemen Layanan:** CRUD layanan & tarif tindakan serta toggle status aktif/nonaktif.
- **Billing & Invoice:** Pembuatan invoice otomatis dari tindakan rekam medis, rincian tagihan ter-*snapshot*, pelunasan tagihan (**Tandai Lunas** dengan pilihan Tunai / Transfer / QRIS), dan mode cetak A4.

### 3. Role Dokter
- **Dashboard Dokter:** Statistik kunjungan hari ini, antrean belum diperiksa, total pasien, dan jadwal kontrol ulang mendatang.
- **Pemeriksaan & Rekam Medis:** Pencatatan berat badan, suhu, keluhan, diagnosa, multi-layanan/tindakan, catatan medis, serta jadwal kontrol/vaksinasi ulang.
- **Riwayat Rekam Medis Pasien:** Penelusuran riwayat pemeriksaan pasien (termasuk mode baca lintas-dokter).

### 4. Role Owner
- **Dashboard Owner:** Total pendapatan, kunjungan belum ditagih, dan grafik pendapatan bulanan interaktif menggunakan **Chart.js**.
- **Laporan Keuangan & Penggajian:**
  - Filter laporan per bulan dan tahun.
  - Perhitungan otomatis jasa dokter (`Rp 20.000` per pasien yang ditangani).
  - Pengaturan gaji bulanan admin dan pencatatan pengeluaran operasional.
  - Perhitungan laba/pendapatan bersih, fitur **Tutup Buku** dengan *snapshot* historis, dan cetak laporan A4.
- **Manajemen Karyawan:** CRUD akun Admin dan Dokter dengan proteksi penghapusan data historis.

---

## Teknologi yang Digunakan

- **Backend:** PHP >= 8.3, Laravel 12
- **Frontend:** Blade, Tailwind CSS v4 (`@tailwindcss/vite`), Vite 7, Vanilla JS, Bootstrap Icons, Chart.js
- **Database:** MySQL / MariaDB (SQLite `:memory:` untuk automated testing)

---

## Instalasi Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/aisyahbunga-codes/satwacare-clinic.git
   cd satwacare-clinic
   ```

2. **Install dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_*`) dan email (`MAIL_*`) pada file `.env`.

4. **Migrasi database & storage link**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

5. **Build aset frontend & jalankan server**
   ```bash
   npm run build
   php artisan serve
   ```

---

## Pengujian

```bash
php artisan test
```
