# Progress Pengembangan Aplikasi SPMB SMK

**Sistem Penerimaan Siswa Baru (SPMB) Sekolah Menengah Kejuruan**  
*Framework: Laravel 13 | PHP 8.3 | Frontend: Inertia.js + Svelte 5 | Database: MySQL | Styling: Vanilla CSS + TailwindCSS v4*

---

## 📌 Status Fitur Utama (22 Modul Terimplementasi)

| No | Modul / Fitur | Status | Deskripsi Singkat |
|---|---|---|---|
| 1 | **Sistem Autentikasi** | ✅ Selesai | Login, Register (default role: `calon-siswa`), Logout, Session protection. |
| 2 | **Multi-Role RBAC** | ✅ Selesai | Dynamic Roles (`Admin`, `Panitia`, `Calon Siswa`) & Permissions berbasis pivot table. |
| 3 | **Biodata Calon Siswa & Ortu** | ✅ Selesai | Data Pribadi, Data Sekolah Asal (SMP/MTs + NPSN 8 digit & Alamat), dan Biodata Ayah & Ibu Lengkap. |
| 4 | **Form Nilai Rapor Per Semester** | ✅ Selesai | Halaman terpisah (`/nilai`) untuk nilai Semester 1-5 (Math, B. Indo, B. Ing, IPA) + hitung rata-rata otomatis. |
| 5 | **Unggah Dokumen (Base64)** | ✅ Selesai | Unggah berkas (JPG/PNG/PDF) yang dikonversi & disimpan berformat string Base64 (`file_base64`) + Modal Preview. |
| 6 | **Kustomisasi Dokumen (Admin)** | ✅ Selesai | Admin dapat menambah/mengatur jenis dokumen wajib & opsional di `/admin/document-types`. |
| 7 | **Simpan Permanen Akun** | ✅ Selesai | Proteksi penguncian draf biodata. Hanya bisa dilakukan jika Biodata, Nilai Rapor 1-5, dan Dokumen Wajib telah lengkap. |
| 8 | **Batal Simpan Permanen (Admin)** | ✅ Selesai | Fitur khusus Admin di `/admin/users` untuk membuka kunci simpan permanen jika terdapat perbaikan data siswa. |
| 9 | **Gelombang, Jalur & Jurusan** | ✅ Selesai | Pemilihan Gelombang, Jalur & **Jurusan Keahlian SMK** (TJKT, PPLG, AKL, MPLB, DKV). Penerbitan Nomor Registrasi (`REG-2026-XXXX`). |
| 10 | **Kelola Gelombang & Edit Wave** | ✅ Selesai | Manajemen CRUD Gelombang Pendaftaran & Jalur Pendaftaran (kuota, periode tanggal, status aktif) + Modal Edit Wave di `/admin/waves`. |
| 11 | **Kelola Jurusan SMK (Admin)** | ✅ Selesai | Fitur CRUD Jurusan Keahlian di `/admin/majors` (Kode, Nama, Deskripsi, Status Aktif & Proteksi Hapus). |
| 12 | **Cetak Kartu Peserta Pendaftaran** | ✅ Selesai | Halaman `/pendaftaran/kartu` dilengkapi Kop Resmi Sekolah, Pasfoto Siswa wajib nampil, QR Code via `api.qrserver.com`, & CSS `@media print`. |
| 13 | **Verifikasi Berkas & QR Scanner** | ✅ Selesai | Halaman `/admin/verifikasi` untuk Admin & Panitia + **Fitur Scan QR Code Kamera Real-time** (`html5-qrcode`) & USB barcode gun. |
| 14 | **Filter Siswa & Non-Siswa (Admin)** | ✅ Selesai | Tab filter di `/admin/users`: Semua User, Calon Siswa, dan Bukan Siswa (Panitia & Admin) lengkap dengan counter real-time. |
| 15 | **CRUD Pengumuman & Berkas** | ✅ Selesai | Manajemen CRUD Pengumuman Admin (`/admin/announcements`) dengan opsi lampiran file (Gambar, PDF, DOC). Tampil di Landing Page & Dashboard. |
| 16 | **Custom Confirmation Modal** | ✅ Selesai | Mengganti dialog `confirm()` browser dengan `ConfirmModal.svelte` bermotif modern Svelte 5. |
| 17 | **Fitur Penerimaan & Kelulusan** | ✅ Selesai | Admin dapat Menolak/Menerima Siswa Lolos Seleksi dengan Catatan Panitia. Siswa yang ditolak diizinkan mendaftar di gelombang berikutnya. |
| 18 | **Bulk Accept & Export/Import CSV** | ✅ Selesai | Multi-select pendaftar untuk Penerimaan/Penolakan Masal (Bulk Accept/Reject) serta fitur Export & Import CSV status pendaftaran di `/admin/verifikasi`. |
| 19 | **Jadwal Pengumuman SNBP/SNBT** | ✅ Selesai | Pengaturan rentang waktu pembukaan kelulusan (`result_start_at` & `result_end_at`) pada Gelombang. Otomatis membuat Pengumuman Publik & mengunci hasil siswa sebelum waktunya. |
| 20 | **Pencarian Kelulusan Publik (3 Param)** | ✅ Selesai | Halaman pencarian publik di `/cek-kelulusan` dengan 3 parameter wajib match (**No. Registrasi**, **NISN**, dan **Tanggal Lahir**) + Tampilan Kartu Hasil Seleksi SNBP/SNBT style. |
| 21 | **Real-time Live Countdown Timer** | ✅ Selesai | Komponen `CountdownTimer.svelte` (`Hari : Jam : Menit : Detik`) yang otomatis menyembunyikan form pencarian kelulusan hingga countdown selesai. |
| 22 | **Dashboard Dinamis & Fix Layout** | ✅ Selesai | Stepper 5-langkah, status verifikasi terverifikasi fix, layout responsif 100dvh, serta bebas horizontal overflow (320px–480px). |

---

## 🛠️ Skema Database & Migrasi Terbaru

1. `users`: Menyimpan data akun utama (`name`, `email`, `password`).
2. `roles`, `permissions`, `role_user`, `permission_role`: Tabel RBAC multi-role dan hak akses terperinci.
3. `student_profiles`:
   - Data Siswa: `nisn`, `nik`, `phone`, `gender`, `birth_place`, `birth_date`, `address`.
   - Data Sekolah Asal: `school_name`, `school_npsn`, `school_address`, `graduation_year`, `previous_major`.
   - Data Ayah Lengkap: `father_name`, `father_nik`, `father_birth_year`, `father_education`, `father_occupation`, `father_income`.
   - Data Ibu Lengkap: `mother_name`, `mother_nik`, `mother_birth_year`, `mother_education`, `mother_occupation`, `mother_income`.
   - Data Alamat Ortu & Telepon: `parent_phone`, `parent_address`.
   - Status: `is_completed`, `is_permanent`, `locked_at`.
4. `student_grades`: Nilai rapor semester 1 sampai 5 per mata pelajaran (`math`, `indonesian`, `english`, `science`, `average`).
5. `document_types`: Persyaratan berkas dokumen yang dikelola Admin (`name`, `description`, `is_required`, `is_active`).
6. `student_documents`: Penyimpanan berkas pendaftaran berformat string Base64 (`file_name`, `file_type`, `file_size`, `file_base64`).
7. `waves` & `tracks`: Gelombang pendaftaran dan Jalur seleksi penerimaan SMK (dilengkapi kolom `result_start_at` & `result_end_at` untuk jadwal pengumuman kelulusan).
8. `majors`: Tabel Jurusan / Program Keahlian SMK (`code`, `name`, `description`, `is_active`).
9. `announcements`: **[BARU]** Tabel Pengumuman Informasi Publik & Jadwal Kelulusan (`title`, `content`, `is_active`, `file_path`, `file_name`).
10. `student_registrations`: Rekam pendaftaran siswa (`registration_number`, `wave_id`, `track_id`, `major_id`, `status` [`pending`, `verified`, `accepted`, `rejected`], `notes`, `verified_at`).

---

## 🔄 Alur Lengkap Sistem SPMB SMK (20 View Svelte 5)

```
- [x] 1. Auth (Login & Register Svelte 5)
- [x] 2. Dashboard Pendaftaran (Dashboard/Index.svelte)
- [x] 3. Biodata Calon Siswa & Ortu (Student/Biodata.svelte)
- [x] 4. Transkrip Nilai Rapor Semester 1-5 (Student/Grades.svelte)
- [x] 5. Unggah Dokumen Base64 (Student/Documents.svelte)
- [x] 6. Pemilihan Gelombang, Jalur & Jurusan (Student/Registration.svelte)
- [x] 7. Cetak Kartu Peserta Pendaftaran (Student/Card.svelte)
- [x] 8. Pencarian Hasil Kelulusan & Countdown (ResultCheck.svelte)
- [x] 9. Kelola User & Filter Siswa/Panitia (Admin/Users/Index.svelte)
- [x] 10. Roles & Permissions Matrix (Admin/Roles/Index.svelte)
- [x] 11. Kelola Gelombang, Jalur & Jadwal Kelulusan (Admin/Waves/Index.svelte)
- [x] 12. Kelola Jurusan SMK (Admin/Majors/Index.svelte)
- [x] 13. Kelola Pengumuman & File Lampiran (Admin/Announcements/Index.svelte)
- [x] 14. Syarat Dokumen Pendaftaran (Admin/DocumentTypes/Index.svelte)
- [x] 15. Verifikasi Berkas, Bulk Accept & Import/Export (Admin/Verification/Index.svelte)
- [x] 16. Detail Verifikasi & Keputusan Penerimaan (Admin/Verification/Show.svelte)
- [x] 17. Landing Page Informasi & Pengumuman (Welcome.svelte)
- [x] 18. Komponen Countdown Timer Live (Components/CountdownTimer.svelte)
- [x] 19. Komponen Modal Konfirmasi Keren (Components/ConfirmModal.svelte)
- [x] 20. Main Layout Responsif & Sidebar Drawer (Layouts/AppLayout.svelte)
```

---

## 🧪 Pengujian Otomatis (Automated Feature Tests)

- **`tests/Feature/PenerimaanTest.php`**: **7 PASSED** (21 assertions)
  1. `test_admin_can_accept_and_reject_student`: Memastikan admin dapat menerima/menolak siswa.
  2. `test_admin_can_bulk_accept_students`: Memastikan penerimaan masal (bulk accept) berfungsi.
  3. `test_admin_can_export_registrations_csv`: Memastikan streaming export CSV data pendaftaran.
  4. `test_rejected_student_can_register_on_next_wave`: Memastikan siswa ditolak dapat mendaftar gelombang berikutnya setelah pengumuman dibuka.
  5. `test_student_cannot_register_next_wave_before_result_schedule_arrives`: Memastikan penguncian pendaftaran ulang sebelum jadwal pengumuman tiba.
  6. `test_result_schedule_auto_creates_announcement_and_controls_visibility`: Memastikan pembuatan pengumuman otomatis dan pengontrolan `isResultVisible()`.
  7. `test_public_can_lookup_result_by_nisn_or_registration_number`: Memastikan pencarian hasil kelulusan dengan 3 parameter (No. Registrasi, NISN, Tanggal Lahir).

---

## 🎨 Kepatuhan Desain & Responsivitas (ANTISLOP-ID.md)

- **Layout Mobile & Desktop**: Topbar sticky dengan backdrop-blur + Off-canvas Mobile Drawer (`100dvh`) dengan Overlay Backdrop & Body Scroll Lock.
- **Verifikasi QR Code**: Pemindaian kamera real-time via `html5-qrcode` & kompatibilitas penuh dengan USB Barcode Scanner gun.
- **Cetak Kartu Peserta**: Pasfoto siswa wajib nampil, QR Code dinamis via `api.qrserver.com`, serta layout cetak bebas navigasi web.
- **Kartu Kelulusan SNBP/SNBT Style**: Desain kartu hasil penerimaan yang menarik, informatif, dan akurat.
- **Aksesibilitas & Clean UI**: Kontras tinggi WCAG AA, `focus-visible` outline biru, ARIA-label, serta bebas em dash (`—`) dan gradien palsu.
