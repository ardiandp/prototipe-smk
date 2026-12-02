<?php

namespace Tests\Feature;

use App\Models\SchoolProfile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function userWithRole(string $roleName): User
    {
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('school-profile.show'))->assertRedirect(route('login'));
    }

    public function test_teacher_cannot_view_school_profile(): void
    {
        $this->actingAs($this->userWithRole('teacher'))
            ->get(route('school-profile.show'))
            ->assertForbidden();
    }

    public function test_principal_can_view_school_profile_read_only(): void
    {
        SchoolProfile::factory()->create(['name' => 'SMK Negeri Test']);
        $principal = $this->userWithRole('principal');

        $this->actingAs($principal)
            ->get(route('school-profile.show'))
            ->assertOk()
            ->assertSee('SMK Negeri Test')
            ->assertDontSee('Ubah Profil');

        $this->actingAs($principal)->get(route('school-profile.edit'))->assertForbidden();
        $this->actingAs($principal)
            ->put(route('school-profile.update'), ['name' => 'Nama Baru'])
            ->assertForbidden();
    }

    public function test_admin_can_update_school_profile(): void
    {
        $profile = SchoolProfile::factory()->create(['npsn' => '12345678']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->put(route('school-profile.update'), [
            'name' => 'SMK Baru',
            'npsn' => '12345678',
            'address' => 'Jl. Baru No. 2',
            'phone' => '08123456789',
            'email' => 'sekolah@example.test',
        ]);

        $response->assertRedirect(route('school-profile.show'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('school_profiles', [
            'id' => $profile->id,
            'name' => 'SMK Baru',
            'npsn' => '12345678',
        ]);
    }

    public function test_npsn_must_be_unique_across_profiles(): void
    {
        $profile = SchoolProfile::factory()->create(['npsn' => '11111111']);
        SchoolProfile::factory()->create(['npsn' => '22222222']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('school-profile.edit'))
            ->put(route('school-profile.update'), [
                'name' => $profile->name,
                'npsn' => '22222222',
            ]);

        $response->assertRedirect(route('school-profile.edit'));
        $response->assertSessionHasErrors('npsn');
    }

    public function test_invalid_profile_data_is_rejected(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('school-profile.edit'))
            ->put(route('school-profile.update'), [
                'name' => '',
                'email' => 'bukan-email',
            ]);

        $response->assertRedirect(route('school-profile.edit'));
        $response->assertSessionHasErrors(['name', 'email']);
    }
}
