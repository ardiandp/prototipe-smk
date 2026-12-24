<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacNavigationTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $roleName): User
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }

    public function test_admin_sees_management_navigation(): void
    {
        $response = $this->actingAs($this->userWithRole('admin'))->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Akademik');
        $response->assertSee('Tahun Ajaran');
        $response->assertSee('Semester');
        $response->assertSee('Kurikulum');
        $response->assertSee('Mapping Mata Pelajaran');
        $response->assertSee('Enrollment Siswa');
        $response->assertSee('Wali Kelas');
        $response->assertSee('Penugasan Guru');
        $response->assertSee('Penjadwalan');
        $response->assertSee('Konfigurasi Hari');
        $response->assertSee('Slot Jam Pelajaran');
        $response->assertSee('Ketersediaan Guru');
        $response->assertSee('Jadwal Mingguan');
        $response->assertSee('Validasi Konflik');
        $response->assertSee('Versi dan Publikasi');
        $response->assertSee('Profil Sekolah');
        $response->assertSee('Kesiswaan');
        $response->assertSee('Siswa');
        $response->assertSee('Wali');
        $response->assertSee('Kepegawaian');
        $response->assertSee('Guru');
        $response->assertSee('Master Data');
        $response->assertSee('Jurusan');
        $response->assertSee('Kompetensi Keahlian');
        $response->assertSee('Tingkat');
        $response->assertSee('Kelas/Rombel');
        $response->assertSee('Ruang');
        $response->assertSee('Mata Pelajaran');
        $response->assertSee('Pengguna');
        $response->assertSee('Role');
        $response->assertSee('Permission');
    }

    public function test_teacher_does_not_see_management_navigation(): void
    {
        $response = $this->actingAs($this->userWithRole('teacher'))->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Akademik');
        $response->assertDontSee('Tahun Ajaran');
        $response->assertDontSee('Semester');
        $response->assertDontSee('Kurikulum');
        $response->assertDontSee('Mapping Mata Pelajaran');
        $response->assertDontSee('Enrollment Siswa');
        $response->assertDontSee('Wali Kelas');
        $response->assertDontSee('Penugasan Guru');
        $response->assertDontSee('Penjadwalan');
        $response->assertDontSee('Konfigurasi Hari');
        $response->assertDontSee('Slot Jam Pelajaran');
        $response->assertDontSee('Ketersediaan Guru');
        $response->assertDontSee('Jadwal Mingguan');
        $response->assertDontSee('Validasi Konflik');
        $response->assertDontSee('Versi dan Publikasi');
        $response->assertDontSee('Profil Sekolah');
        $response->assertDontSee('Daftar Pengguna');
        $response->assertDontSee('Atur Permission');
        $response->assertDontSee('Pengaturan');
        $response->assertDontSee('Master Data');
        $response->assertDontSee('Jurusan');
        $response->assertDontSee('Kompetensi Keahlian');
        $response->assertDontSee('Kelas/Rombel');
        $response->assertDontSee('Ruang');
        $response->assertDontSee('Mata Pelajaran');
    }

    public function test_teacher_cannot_access_management_urls_directly(): void
    {
        $teacher = $this->userWithRole('teacher');

        foreach (['/users', '/roles', '/permissions'] as $url) {
            $this->actingAs($teacher)->get($url)->assertForbidden();
        }
    }

    public function test_principal_can_view_users_but_not_manage_rbac(): void
    {
        $principal = $this->userWithRole('principal');

        $response = $this->actingAs($principal)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Akademik');
        $response->assertSee('Tahun Ajaran');
        $response->assertSee('Semester');
        $response->assertSee('Kurikulum');
        $response->assertSee('Mapping Mata Pelajaran');
        $response->assertSee('Enrollment Siswa');
        $response->assertSee('Wali Kelas');
        $response->assertSee('Penugasan Guru');
        $response->assertSee('Penjadwalan');
        $response->assertSee('Konfigurasi Hari');
        $response->assertSee('Slot Jam Pelajaran');
        $response->assertSee('Ketersediaan Guru');
        $response->assertSee('Jadwal Mingguan');
        $response->assertSee('Validasi Konflik');
        $response->assertSee('Versi dan Publikasi');
        $response->assertSee('Profil Sekolah');
        $response->assertDontSee('Role');
        $response->assertDontSee('Permission');

        $this->actingAs($principal)->get('/users')->assertOk();
        $this->actingAs($principal)->get('/roles')->assertForbidden();
        $this->actingAs($principal)->get('/permissions')->assertForbidden();
        $this->actingAs($principal)->get('/users/'.User::factory()->create()->id.'/edit')->assertForbidden();
    }

    public function test_guest_is_redirected_from_management_urls(): void
    {
        $this->get('/users')->assertRedirect('/login');
        $this->get('/roles')->assertRedirect('/login');
        $this->get('/permissions')->assertRedirect('/login');
    }
}
