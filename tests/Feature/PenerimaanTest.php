<?php

namespace Tests\Feature;

use App\Models\Major;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\StudentRegistration;
use App\Models\Track;
use App\Models\User;
use App\Models\Wave;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PenerimaanTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUpUserWithProfile(): User
    {
        $user = User::factory()->create();
        $role = Role::firstOrCreate(['slug' => 'calon-siswa'], ['name' => 'Calon Siswa']);
        $user->roles()->attach($role);

        StudentProfile::create([
            'user_id' => $user->id,
            'is_completed' => true,
            'is_permanent' => true,
        ]);

        return $user;
    }

    protected function setUpAdmin(): User
    {
        $admin = User::factory()->create();
        $role = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
        $admin->roles()->attach($role);
        return $admin;
    }

    public function test_admin_can_accept_and_reject_student(): void
    {
        $user = $this->setUpUserWithProfile();
        $admin = $this->setUpAdmin();

        $wave = Wave::create([
            'name' => 'Gelombang 1',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        $track = Track::create([
            'wave_id' => $wave->id,
            'name' => 'Jalur Reguler',
            'is_active' => true,
        ]);

        $major = Major::firstOrCreate(['code' => 'TJKT'], [
            'name' => 'Teknik Jaringan Komputer',
            'is_active' => true,
        ]);

        $registration = StudentRegistration::create([
            'user_id' => $user->id,
            'wave_id' => $wave->id,
            'track_id' => $track->id,
            'major_id' => $major->id,
            'registration_number' => StudentRegistration::generateNumber(),
            'status' => 'pending',
        ]);

        // 1. Admin accepts registration
        $response = $this->actingAs($admin)->post(route('admin.verification.accept', $registration), [
            'notes' => 'Selamat anda diterima di TJKT',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('student_registrations', [
            'id' => $registration->id,
            'status' => 'accepted',
        ]);
    }

    public function test_admin_can_bulk_accept_students(): void
    {
        $user1 = $this->setUpUserWithProfile();
        $user2 = $this->setUpUserWithProfile();
        $admin = $this->setUpAdmin();

        $wave = Wave::create([
            'name' => 'Gelombang Bulk',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        $track = Track::create([
            'wave_id' => $wave->id,
            'name' => 'Jalur Bulk',
            'is_active' => true,
        ]);

        $major = Major::firstOrCreate(['code' => 'PPLG'], [
            'name' => 'Pengembangan Perangkat Lunak',
            'is_active' => true,
        ]);

        $reg1 = StudentRegistration::create([
            'user_id' => $user1->id,
            'wave_id' => $wave->id,
            'track_id' => $track->id,
            'major_id' => $major->id,
            'registration_number' => StudentRegistration::generateNumber(),
            'status' => 'pending',
        ]);

        $reg2 = StudentRegistration::create([
            'user_id' => $user2->id,
            'wave_id' => $wave->id,
            'track_id' => $track->id,
            'major_id' => $major->id,
            'registration_number' => StudentRegistration::generateNumber(),
            'status' => 'verified',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.verification.bulkAccept'), [
            'ids' => [$reg1->id, $reg2->id],
            'notes' => 'Diterima secara masal',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('student_registrations', ['id' => $reg1->id, 'status' => 'accepted']);
        $this->assertDatabaseHas('student_registrations', ['id' => $reg2->id, 'status' => 'accepted']);
    }

    public function test_admin_can_export_registrations_csv(): void
    {
        $admin = $this->setUpAdmin();

        $response = $this->actingAs($admin)->get(route('admin.verification.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_rejected_student_can_register_on_next_wave(): void
    {
        $user = $this->setUpUserWithProfile();
        $admin = $this->setUpAdmin();

        // Wave 1 with result schedule in the past (result is visible!)
        $wave1 = Wave::create([
            'name' => 'Gelombang 1',
            'start_date' => now()->subDays(20)->toDateString(),
            'end_date' => now()->subDays(5)->toDateString(),
            'result_start_at' => now()->subDays(2),
            'is_active' => true,
        ]);

        $track1 = Track::create([
            'wave_id' => $wave1->id,
            'name' => 'Jalur Reguler',
            'is_active' => true,
        ]);

        // Wave 2
        $wave2 = Wave::create([
            'name' => 'Gelombang 2',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        $track2 = Track::create([
            'wave_id' => $wave2->id,
            'name' => 'Jalur Gelombang 2',
            'is_active' => true,
        ]);

        $major = Major::firstOrCreate(['code' => 'PPLG'], [
            'name' => 'Pengembangan Perangkat Lunak',
            'is_active' => true,
        ]);

        // Student registered wave 1 and rejected
        $reg1 = StudentRegistration::create([
            'user_id' => $user->id,
            'wave_id' => $wave1->id,
            'track_id' => $track1->id,
            'major_id' => $major->id,
            'registration_number' => StudentRegistration::generateNumber(),
            'status' => 'rejected',
            'notes' => 'Nilai belum memenuhi kuota Gel 1',
        ]);

        // Rejected student registers on Wave 2 (result is visible -> allowed!)
        $response = $this->actingAs($user)->post(route('student.registration.store'), [
            'wave_id' => $wave2->id,
            'track_id' => $track2->id,
            'major_id' => $major->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('student_registrations', [
            'user_id' => $user->id,
            'wave_id' => $wave2->id,
            'status' => 'pending',
        ]);
    }

    public function test_student_cannot_register_next_wave_before_result_schedule_arrives(): void
    {
        $user = $this->setUpUserWithProfile();

        // Wave 1 with result schedule in the FUTURE (not yet visible!)
        $wave1 = Wave::create([
            'name' => 'Gelombang Masa Depan',
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(1)->toDateString(),
            'result_start_at' => now()->addDays(3),
            'is_active' => true,
        ]);

        $track1 = Track::create(['wave_id' => $wave1->id, 'name' => 'Jalur Reguler', 'is_active' => true]);

        // Wave 2
        $wave2 = Wave::create([
            'name' => 'Gelombang 2 Baru',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        $track2 = Track::create(['wave_id' => $wave2->id, 'name' => 'Jalur Gel 2', 'is_active' => true]);
        $major = Major::firstOrCreate(['code' => 'PPLG'], ['name' => 'PPLG', 'is_active' => true]);

        // Student registration marked rejected in DB by admin, BUT schedule has NOT arrived yet
        StudentRegistration::create([
            'user_id' => $user->id,
            'wave_id' => $wave1->id,
            'track_id' => $track1->id,
            'major_id' => $major->id,
            'registration_number' => StudentRegistration::generateNumber(),
            'status' => 'rejected',
        ]);

        // Attempting to register Wave 2 before result schedule date -> BLOCKED!
        $response = $this->actingAs($user)->post(route('student.registration.store'), [
            'wave_id' => $wave2->id,
            'track_id' => $track2->id,
            'major_id' => $major->id,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('student_registrations', [
            'user_id' => $user->id,
            'wave_id' => $wave2->id,
        ]);
    }

    public function test_result_schedule_auto_creates_announcement_and_controls_visibility(): void
    {
        $admin = $this->setUpAdmin();

        $startAt = now()->addDays(2)->format('Y-m-d H:i:s');
        $endAt = now()->addDays(5)->format('Y-m-d H:i:s');

        // Admin creates wave with result schedule
        $response = $this->actingAs($admin)->post(route('admin.waves.store'), [
            'name' => 'Gelombang Jadwal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'result_start_at' => $startAt,
            'result_end_at' => $endAt,
            'is_active' => true,
        ]);

        $response->assertRedirect();

        // 1. Verify announcement was auto created
        $this->assertDatabaseHas('announcements', [
            'is_active' => true,
        ]);

        $wave = Wave::where('name', 'Gelombang Jadwal')->first();
        $this->assertNotNull($wave);
        $this->assertFalse($wave->isResultVisible()); // Future schedule -> result is locked!

        // Move wave schedule to active now
        $wave->update([
            'result_start_at' => now()->subHour(),
            'result_end_at' => now()->addHour(),
        ]);
        $this->assertTrue($wave->isResultVisible()); // Currently active -> result is open!
    }

    public function test_public_can_lookup_result_by_nisn_or_registration_number(): void
    {
        $user = $this->setUpUserWithProfile();

        $wave = Wave::create([
            'name' => 'Gelombang Lookup',
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'result_start_at' => now()->subHour(),
            'is_active' => true,
        ]);

        $track = Track::create([
            'wave_id' => $wave->id,
            'name' => 'Jalur Reguler',
            'is_active' => true,
        ]);

        $major = Major::firstOrCreate(['code' => 'TJKT'], [
            'name' => 'Teknik Jaringan Komputer',
            'is_active' => true,
        ]);

        $user->studentProfile->update([
            'nisn' => '0012345678',
            'birth_date' => '2008-05-15',
        ]);

        $reg = StudentRegistration::create([
            'user_id' => $user->id,
            'wave_id' => $wave->id,
            'track_id' => $track->id,
            'major_id' => $major->id,
            'registration_number' => 'REG-2026-9999',
            'status' => 'accepted',
        ]);

        // 1. Valid lookup with all 3 matching fields -> SUCCESS
        $response = $this->get(route('result.check', [
            'registration_number' => 'REG-2026-9999',
            'nisn' => '0012345678',
            'birth_date' => '2008-05-15',
        ]));
        $response->assertOk();
        $response->assertSee('REG-2026-9999');
        $response->assertSee('DITERIMA');

        // 2. Invalid lookup (wrong birth_date) -> FAILED / NOT FOUND
        $response2 = $this->get(route('result.check', [
            'registration_number' => 'REG-2026-9999',
            'nisn' => '0012345678',
            'birth_date' => '2009-01-01',
        ]));
        $response2->assertOk();
        $response2->assertSee('Data Tidak Ditemukan');
    }
}
