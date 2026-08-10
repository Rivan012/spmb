# SPMB SMK — Sistem Penerimaan Siswa Baru Online

Aplikasi **Sistem Penerimaan Siswa Baru (SPMB)** resmi berbasis web untuk Sekolah Menengah Kejuruan (SMK) dengan teknologi modern, cepat, transparan, dan responsif.

![Tech Stack](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php)
![Svelte 5](https://img.shields.io/badge/Svelte-5-FF3E00?style=for-the-badge&logo=svelte)
![Inertia.js](https://img.shields.io/badge/Inertia.js-Modern_SPA-9553E8?style=for-the-badge&logo=inertia)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql)

---

## ✨ Fitur-Fitur Unggulan

### 🎓 Bagi Calon Siswa
- **Autentikasi & Registrasi Akun**: Pendaftaran mandiri siswa baru.
- **Pengisian Biodata Lengkap**: Data Diri, Sekolah Asal (SMP/MTs + NPSN 8 digit), serta Data Ayah & Ibu Lengkap.
- **Transkrip Nilai Rapor Semester 1–5**: Input nilai mata pelajaran utama (Matematika, B. Indonesia, B. Inggris, IPA) dengan perhitungan rata-rata otomatis.
- **Unggah Dokumen Base64**: Upload berkas persyaratan (Kartu Keluarga, Ijazah/SKL, Akta, dll) dengan format Base64 & Modal Preview.
- **Pemilihan Gelombang, Jalur & Jurusan SMK**: Pilihan Jurusan Keahlian (TJKT, PPLG, AKL, MPLB, DKV) & penerbitan Nomor Registrasi (`REG-2026-XXXX`).
- **Cetak Kartu Peserta Pendaftaran**: Lengkap dengan Kop Resmi Sekolah, Pasfoto 3x4 Siswa, QR Code Verifikasi, dan layout ramah cetak (`@media print`).
- **Status Penerimaan & Pendaftaran Ulang**: Pengumuman hasil seleksi (Diterima / Ditolak) serta opsi mendaftar pada gelombang berikutnya jika ditolak.

### 🏛️ Bagi Admin & Panitia SPMB
- **Dashboard Analitik & Statistik Real-time**: Ringkasan pendaftar, grafik jurusan favorit, serta stepper progress pendaftaran.
- **Manajemen Role & Hak Akses (RBAC)**: Multi-role dinamis (`Admin`, `Panitia`, `Calon Siswa`) berbasis permission matrix.
- **Verifikasi Berkas & Real-time QR Scanner**: Pemindaian QR Code Kamera (`html5-qrcode`) & USB barcode gun scanner untuk verifikasi berkas cepat.
- **Bulk Accept & Export / Import CSV**: Keputusan penerimaan/penolakan masal (batch) serta streaming export/import CSV data pendaftaran.
- **Kelola Gelombang, Jalur & Jurusan SMK**: CRUD Gelombang Pendaftaran, Kuota Jalur, dan Jurusan Keahlian SMK.
- **CRUD Pengumuman Publik & Berkas Lampiran**: Pembuatan pengumuman resmi dengan opsi lampiran file (Gambar, PDF, DOC).
- **Jadwal Pengumuman Kelulusan (SNBP/SNBT Style)**: Setting rentang tanggal/jam pengumuman hasil seleksi dengan fitur otomatisasi pengumuman publik.

### 🔍 Fitur Publik
- **Pencarian Kelulusan 3 Parameter Wajib**: Pengecekan hasil seleksi publik di `/cek-kelulusan` dengan mencocokkan **No. Registrasi**, **NISN**, dan **Tanggal Lahir**.
- **Real-time Live Countdown Timer**: Komponen hitung mundur live (`Hari : Jam : Menit : Detik`) yang menyembunyikan form pencarian secara otomatis hingga waktu pengumuman resmi dibuka.

---

## 🚀 Panduan Instalasi & Pengoperasian

### 1. Prasyarat Sistem
- PHP >= 8.3
- Composer >= 2.x
- Node.js >= 18.x & NPM
- MySQL Server

### 2. Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/username/spmb-smk.git
cd spmb-smk

# 2. Install dependency PHP & JavaScript
composer install
npm install

# 3. Salin file lingkungan (.env)
cp .env.example .env

# 4. Generate App Key
php artisan key:generate

# 5. Konfigurasi Database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spmb
DB_USERNAME=root
DB_PASSWORD=

# 6. Jalankan Database Migration & Seeder
php artisan migrate --seed

# 7. Jalankan Server Development
npm run dev
php artisan serve
```

---

## 🧪 Pengujian Otomatis (Testing)

Proyek ini telah dilengkapi dengan pengujian otomatis *Feature Test* untuk memastikan stabilitas alur pendaftaran, penerimaan masal, jadwal kelulusan, dan pencarian hasil:

```bash
php artisan test --filter PenerimaanTest
```

---

## 📄 Lisensi

Aplikasi SPMB SMK ini berlisensi terbuka di bawah [MIT License](LICENSE).
