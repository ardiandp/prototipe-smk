<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherMasterTest extends TestCase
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

    /** @param array<string, mixed> $overrides */
    private function teacherPayload(array $overrides = []): array
    {
        return array_merge([
            'employee_number' => 'PEG-0001',
            'nuptk' => '1234567890123456',
            'full_name' => 'Budi Hartono',
            'phone' => '081234567890',
            'email' => 'budi.hartono@example.test',
            'status' => 'active',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_teacher_pages(): void
    {
        $this->get(route('teachers.index'))->assertRedirect(route('login'));
        $this->get(route('teachers.create'))->assertRedirect(route('login'));
    }

    public function test_teacher_role_cannot_manage_teacher_master(): void
    {
        $teacher = Teacher::factory()->create();
        $user = $this->userWithRole('teacher');

        $this->actingAs($user)->get(route('teachers.index'))->assertForbidden();
        $this->actingAs($user)->get(route('teachers.create'))->assertForbidden();
        $this->actingAs($user)->get(route('teachers.show', $teacher))->assertForbidden();
        $this->actingAs($user)->get(route('teachers.edit', $teacher))->assertForbidden();
        $this->actingAs($user)->post(route('teachers.store'), [])->assertForbidden();
    }

    public function test_principal_can_view_teachers_but_cannot_mutate(): void
    {
        $teacher = Teacher::factory()->create(['full_name' => 'Siti Rahayu']);
        $principal = $this->userWithRole('principal');

        $this->actingAs($principal)
            ->get(route('teachers.index'))
            ->assertOk()
            ->assertSee('Siti Rahayu');

        $this->actingAs($principal)->get(route('teachers.show', $teacher))->assertOk();
        $this->actingAs($principal)->get(route('teachers.create'))->assertForbidden();
        $this->actingAs($principal)->get(route('teachers.edit', $teacher))->assertForbidden();

        $this->actingAs($principal)
            ->post(route('teachers.store'), $this->teacherPayload())
            ->assertForbidden();

        $this->actingAs($principal)
            ->patch(route('teachers.deactivate', $teacher))
            ->assertForbidden();

        $this->assertDatabaseMissing('teachers', ['employee_number' => 'PEG-0001']);
        $this->assertSame('active', $teacher->fresh()->status);
    }

    public function test_admin_can_create_teacher_with_employee_number(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('teachers.store'), $this->teacherPayload());

        $response->assertRedirect(route('teachers.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('teachers', [
            'employee_number' => 'PEG-0001',
            'full_name' => 'Budi Hartono',
            'status' => 'active',
        ]);
    }

    public function test_employee_number_is_optional(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('teachers.store'), $this->teacherPayload([
            'employee_number' => null,
            'email' => 'tanpa.nomor@example.test',
        ]));

        $response->assertRedirect(route('teachers.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('teachers', [
            'employee_number' => null,
            'full_name' => 'Budi Hartono',
        ]);
    }

    public function test_duplicate_employee_number_is_rejected(): void
    {
        Teacher::factory()->create(['employee_number' => 'PEG-0001']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('teachers.create'))
            ->post(route('teachers.store'), $this->teacherPayload([
                'employee_number' => 'PEG-0001',
                'email' => 'lain@example.test',
            ]));

        $response->assertRedirect(route('teachers.create'));
        $response->assertSessionHasErrors('employee_number');
    }

    public function test_multiple_teachers_may_have_empty_employee_number(): void
    {
        Teacher::factory()->withoutEmployeeNumber()->create();
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('teachers.store'), $this->teacherPayload([
            'employee_number' => null,
            'email' => 'kedua@example.test',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertSame(2, Teacher::whereNull('employee_number')->count());
    }

    public function test_teacher_can_keep_employee_number_on_update(): void
    {
        $teacher = Teacher::factory()->create([
            'employee_number' => 'PEG-0001',
            'full_name' => 'Budi Hartono',
        ]);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->put(route('teachers.update', $teacher), $this->teacherPayload([
            'full_name' => 'Budi Hartono Revisi',
        ]));

        $response->assertRedirect(route('teachers.index'));
        $response->assertSessionHasNoErrors();
        $this->assertSame('Budi Hartono Revisi', $teacher->fresh()->full_name);
    }

    public function test_admin_can_deactivate_teacher(): void
    {
        $teacher = Teacher::factory()->create(['status' => 'active']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->patch(route('teachers.deactivate', $teacher));

        $response->assertRedirect(route('teachers.index'));
        $this->assertSame('inactive', $teacher->fresh()->status);
        $this->assertFalse($teacher->fresh()->isAssignable());
    }

    public function test_teacher_list_can_be_searched_and_filtered(): void
    {
        Teacher::factory()->create([
            'employee_number' => 'PEG-0001',
            'full_name' => 'Budi Hartono',
        ]);
        Teacher::factory()->inactive()->create([
            'employee_number' => 'PEG-0002',
            'full_name' => 'Siti Rahayu',
        ]);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('teachers.index', ['q' => 'PEG-0001']))
            ->assertOk()
            ->assertSee('Budi Hartono')
            ->assertDontSee('Siti Rahayu');

        $this->actingAs($admin)
            ->get(route('teachers.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Siti Rahayu')
            ->assertDontSee('Budi Hartono');
    }

    public function test_invalid_teacher_payload_is_rejected(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('teachers.create'))
            ->post(route('teachers.store'), [
                'full_name' => '',
                'email' => 'bukan-email',
                'status' => 'unknown',
            ]);

        $response->assertRedirect(route('teachers.create'));
        $response->assertSessionHasErrors(['full_name', 'email', 'status']);
    }

    public function test_teacher_detail_shows_identity_and_account_state(): void
    {
        $admin = $this->userWithRole('admin');
        $teacher = Teacher::factory()->create([
            'employee_number' => 'PEG-0099',
            'full_name' => 'Dewi Kartika',
        ]);

        $this->actingAs($admin)
            ->get(route('teachers.show', $teacher))
            ->assertOk()
            ->assertSee('Dewi Kartika')
            ->assertSee('PEG-0099')
            ->assertSee('Belum terhubung');
    }
}