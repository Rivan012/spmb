<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ─── Create Default Roles ────────────────────────
        $adminRole = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
            'description' => 'Administrator sistem dengan akses penuh',
            'color' => '#dc2626',
        ]);

        $panitiaRole = Role::create([
            'name' => 'Panitia',
            'slug' => 'panitia',
            'description' => 'Panitia penerimaan mahasiswa baru',
            'color' => '#2563eb',
        ]);

        $reviewerRole = Role::create([
            'name' => 'Reviewer',
            'slug' => 'reviewer',
            'description' => 'Reviewer berkas pendaftaran',
            'color' => '#7c3aed',
        ]);

        $calonSiswaRole = Role::create([
            'name' => 'Calon Siswa',
            'slug' => 'calon-siswa',
            'description' => 'Calon siswa yang mendaftar ke SMK',
            'color' => '#059669',
        ]);

        // ─── Create Default Permissions ──────────────────
        $permissions = [
            // User Management
            ['name' => 'Kelola User', 'slug' => 'manage-users', 'group' => 'User Management', 'description' => 'Dapat mengelola data user'],
            ['name' => 'Lihat User', 'slug' => 'view-users', 'group' => 'User Management', 'description' => 'Dapat melihat daftar user'],

            // Role Management
            ['name' => 'Kelola Role', 'slug' => 'manage-roles', 'group' => 'Role Management', 'description' => 'Dapat mengelola role dan permission'],

            // Pendaftaran
            ['name' => 'Buat Pendaftaran', 'slug' => 'create-registration', 'group' => 'Pendaftaran', 'description' => 'Dapat membuat pendaftaran baru'],
            ['name' => 'Lihat Pendaftaran', 'slug' => 'view-registrations', 'group' => 'Pendaftaran', 'description' => 'Dapat melihat daftar pendaftaran'],
            ['name' => 'Review Pendaftaran', 'slug' => 'review-registrations', 'group' => 'Pendaftaran', 'description' => 'Dapat me-review pendaftaran'],
            ['name' => 'Approve Pendaftaran', 'slug' => 'approve-registrations', 'group' => 'Pendaftaran', 'description' => 'Dapat menyetujui/menolak pendaftaran'],

            // Pengumuman
            ['name' => 'Kelola Pengumuman', 'slug' => 'manage-announcements', 'group' => 'Pengumuman', 'description' => 'Dapat membuat dan mengelola pengumuman'],
            ['name' => 'Lihat Pengumuman', 'slug' => 'view-announcements', 'group' => 'Pengumuman', 'description' => 'Dapat melihat pengumuman'],

            // Laporan
            ['name' => 'Lihat Laporan', 'slug' => 'view-reports', 'group' => 'Laporan', 'description' => 'Dapat melihat laporan dan statistik'],
            ['name' => 'Export Laporan', 'slug' => 'export-reports', 'group' => 'Laporan', 'description' => 'Dapat mengekspor laporan'],
        ];

        foreach ($permissions as $perm) {
            Permission::create($perm);
        }

        // ─── Assign Permissions to Roles ─────────────────
        // Admin gets all permissions
        $adminRole->permissions()->attach(Permission::all()->pluck('id'));

        // Panitia
        $panitiaRole->permissions()->attach(
            Permission::whereIn('slug', [
                'view-users',
                'view-registrations',
                'approve-registrations',
                'manage-announcements',
                'view-announcements',
                'view-reports',
                'export-reports',
            ])->pluck('id')
        );

        // Reviewer
        $reviewerRole->permissions()->attach(
            Permission::whereIn('slug', [
                'view-registrations',
                'review-registrations',
                'view-announcements',
            ])->pluck('id')
        );

        // Calon Siswa
        $calonSiswaRole->permissions()->attach(
            Permission::whereIn('slug', [
                'create-registration',
                'view-announcements',
            ])->pluck('id')
        );

        // ─── Create Default Admin User ───────────────────
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@spmb.test',
            'password' => bcrypt('password'),
        ]);
        $admin->roles()->attach($adminRole);

        // Create sample Panitia user
        $panitia = User::factory()->create([
            'name' => 'Panitia SPMB',
            'email' => 'panitia@spmb.test',
            'password' => bcrypt('password'),
        ]);
        $panitia->roles()->attach($panitiaRole);

        // Create sample Reviewer user
        $reviewer = User::factory()->create([
            'name' => 'Reviewer Berkas',
            'email' => 'reviewer@spmb.test',
            'password' => bcrypt('password'),
        ]);
        $reviewer->roles()->attach($reviewerRole);

        // Create sample Calon Siswa user
        $calonSiswa = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
        ]);
        $calonSiswa->roles()->attach($calonSiswaRole);

        // Create a multi-role user (Admin + Panitia)
        $multiRole = User::factory()->create([
            'name' => 'Super Panitia',
            'email' => 'super@spmb.test',
            'password' => bcrypt('password'),
        ]);
        $multiRole->roles()->attach([$adminRole->id, $panitiaRole->id]);

        // ─── Create Default Waves & Tracks ───────────────
        $wave1 = \App\Models\Wave::create([
            'name' => 'Gelombang 1 - Utamakan Pilihan',
            'description' => 'Pendaftaran gelombang pertama dengan keringanan biaya administrasi & bebas tes fisik awal.',
            'start_date' => '2026-02-01',
            'end_date' => '2026-04-30',
            'is_active' => true,
        ]);

        $wave1->tracks()->createMany([
            [
                'name' => 'Jalur Prestasi Akademik',
                'description' => 'Berdasarkan nilai rapor SMP/MTs semester 1-5 minimal rata-rata 80.00.',
                'quota' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Jalur Reguler & Tes Minat Bakat',
                'description' => 'Jalur umum melalui tes tertulis & wawancara peminatan jurusan SMK.',
                'quota' => 120,
                'is_active' => true,
            ],
            [
                'name' => 'Jalur Afirmasi / KIP',
                'description' => 'Khusus pemegang Kartu Indonesia Pintar (KIP) atau Program Keluarga Harapan (PKH).',
                'quota' => 30,
                'is_active' => true,
            ],
        ]);

        $wave2 = \App\Models\Wave::create([
            'name' => 'Gelombang 2 - Reguler',
            'description' => 'Pendaftaran gelombang kedua untuk sisa kuota peminatan jurusan.',
            'start_date' => '2026-05-01',
            'end_date' => '2026-06-30',
            'is_active' => true,
        ]);

        $wave2->tracks()->createMany([
            [
                'name' => 'Jalur Reguler',
                'description' => 'Jalur seleksi reguler sisa sisa kuota jurusan.',
                'quota' => 60,
                'is_active' => true,
            ],
        ]);

        // ─── Create Default Required Document Types ─────────
        $docTypes = [
            [
                'name' => 'Kartu Keluarga (KK)',
                'description' => 'Scan/foto jelas Kartu Keluarga asli atau legalisir.',
                'is_required' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Akte Kelahiran',
                'description' => 'Scan/foto jelas Akte Kelahiran calon siswa.',
                'is_required' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Pas Foto 3x4',
                'description' => 'Pas foto formal berlatar merah atau biru.',
                'is_required' => true,
                'is_active' => true,
            ],
            [
                'name' => 'SKL / Ijazah SMP/MTs',
                'description' => 'Surat Keterangan Lulus atau Ijazah SMP/MTs sederajat.',
                'is_required' => true,
                'is_active' => true,
            ],
            [
                'name' => 'KIP / KKS / PKH (Opsional)',
                'description' => 'Khusus pendaftar Jalur Afirmasi.',
                'is_required' => false,
                'is_active' => true,
            ],
        ];

        foreach ($docTypes as $dt) {
            \App\Models\DocumentType::create($dt);
        }
    }
}
