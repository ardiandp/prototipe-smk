<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminThemeAndTablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_adminlte_light_and_dark_theme_controls(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('data-bs-theme="light"', false);
        $response->assertSee('data-bs-theme-value="light"', false);
        $response->assertSee('data-bs-theme-value="dark"', false);
        $response->assertSee('Terang');
        $response->assertSee('Gelap');
    }

    public function test_student_table_renders_all_rows_for_datatables_search_and_paging(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        Student::factory()->count(15)->create();
        Student::factory()->create([
            'nis' => '99999',
            'nisn' => '9999999999',
            'full_name' => 'Siswa Urutan Terakhir',
        ]);

        $response = $this->actingAs($admin)->get(route('students.index'));

        $response->assertOk();
        $response->assertSee('Siswa Urutan Terakhir');
        $response->assertSee('name="q"', false);
        $response->assertSee('data-bs-theme-value="dark"', false);
    }
}
