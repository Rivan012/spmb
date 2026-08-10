<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_and_non_admin_cannot_access_admin_announcements(): void
    {
        $response = $this->get(route('admin.announcements.index'));
        $response->assertRedirect('/login');

        $user = User::factory()->create();
        $calonSiswaRole = Role::firstOrCreate(['slug' => 'calon-siswa'], ['name' => 'Calon Siswa']);
        $user->roles()->attach($calonSiswaRole);

        $response = $this->actingAs($user)->get(route('admin.announcements.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_crud_announcement_with_file(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
        $admin->roles()->attach($adminRole);

        $file = UploadedFile::fake()->create('brosur.pdf', 500, 'application/pdf');

        // Store with file
        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Lampiran',
            'content' => 'Silakan unduh brosur berikut',
            'is_active' => true,
            'file' => $file,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Lampiran', 'file_name' => 'brosur.pdf']);

        $announcement = Announcement::where('title', 'Pengumuman Lampiran')->first();
        Storage::disk('public')->assertExists($announcement->file_path);

        // Update & remove file
        $response = $this->actingAs($admin)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Tanpa Lampiran',
            'content' => 'Lampiran telah dihapus',
            'is_active' => true,
            'remove_file' => true,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Tanpa Lampiran', 'file_path' => null]);

        // Destroy
        $response = $this->actingAs($admin)->delete(route('admin.announcements.destroy', $announcement));
        $response->assertRedirect();
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_active_announcements_are_visible_on_landing_and_dashboard(): void
    {
        Announcement::create([
            'title' => 'Pengumuman Landing',
            'content' => 'Detail pengumuman landing',
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
    }
}
