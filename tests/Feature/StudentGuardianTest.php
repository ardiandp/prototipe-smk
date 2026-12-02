<?php

namespace Tests\Feature;

use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentGuardianTest extends TestCase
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
    private function studentPayload(array $overrides = []): array
    {
        return array_merge([
            'nis' => '24001',
            'nisn' => '0072123456',
            'full_name' => 'Budi Santoso',
            'gender' => 'L',
            'birth_place' => 'Bandung',
            'birth_date' => '2008-05-12',
            'address' => 'Jl. Merdeka No. 1',
            'phone' => '081234567890',
            'admission_year' => 2024,
            'status' => 'active',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_student_pages(): void
    {
        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('students.create'))->assertRedirect(route('login'));
        $this->get(route('guardians.index'))->assertRedirect(route('login'));
    }

    public function test_teacher_cannot_access_student_or_guardian_management(): void
    {
        $student = Student::factory()->create();
        $guardian = Guardian::factory()->create();
        $teacher = $this->userWithRole('teacher');

        $this->actingAs($teacher)->get(route('students.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('students.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('students.show', $student))->assertForbidden();
        $this->actingAs($teacher)->get(route('students.edit', $student))->assertForbidden();
        $this->actingAs($teacher)->post(route('students.store'), [])->assertForbidden();

        $this->actingAs($teacher)->get(route('guardians.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('guardians.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('guardians.show', $guardian))->assertForbidden();
        $this->actingAs($teacher)->get(route('guardians.edit', $guardian))->assertForbidden();
    }

    public function test_principal_can_view_but_cannot_mutate_students(): void
    {
        $student = Student::factory()->create(['full_name' => 'Siti Aminah']);
        $principal = $this->userWithRole('principal');

        $this->actingAs($principal)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Siti Aminah');

        $this->actingAs($principal)->get(route('students.show', $student))->assertOk();
        $this->actingAs($principal)->get(route('students.create'))->assertForbidden();
        $this->actingAs($principal)->get(route('students.edit', $student))->assertForbidden();

        $this->actingAs($principal)
            ->post(route('students.store'), $this->studentPayload())
            ->assertForbidden();

        $this->actingAs($principal)
            ->patch(route('students.deactivate', $student))
            ->assertForbidden();

        $this->assertSame('active', $student->fresh()->status);
        $this->assertDatabaseMissing('students', ['nis' => '24001']);
    }

    public function test_admin_can_create_a_student(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('students.store'), $this->studentPayload());

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('students', [
            'nis' => '24001',
            'nisn' => '0072123456',
            'full_name' => 'Budi Santoso',
            'status' => 'active',
        ]);
    }

    public function test_duplicate_nis_is_rejected(): void
    {
        Student::factory()->create(['nis' => '24001']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('students.create'))
            ->post(route('students.store'), $this->studentPayload([
                'nis' => '24001',
                'nisn' => '9999999999',
            ]));

        $response->assertRedirect(route('students.create'));
        $response->assertSessionHasErrors('nis');
    }

    public function test_duplicate_nisn_is_rejected(): void
    {
        Student::factory()->create(['nis' => '24001', 'nisn' => '0072123456']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('students.create'))
            ->post(route('students.store'), $this->studentPayload([
                'nis' => '24002',
                'nisn' => '0072123456',
            ]));

        $response->assertRedirect(route('students.create'));
        $response->assertSessionHasErrors('nisn');
    }

    public function test_empty_nisn_is_allowed_for_multiple_students(): void
    {
        Student::factory()->create(['nis' => '24001', 'nisn' => null]);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->post(route('students.store'), $this->studentPayload([
            'nis' => '24002',
            'nisn' => null,
        ]));

        $response->assertSessionHasNoErrors();

        $this->assertSame(2, Student::whereNull('nisn')->count());
    }

    public function test_student_can_have_same_nisn_kept_on_update(): void
    {
        $student = Student::factory()->create([
            'nis' => '24001',
            'nisn' => '0072123456',
            'full_name' => 'Budi Santoso',
        ]);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->put(route('students.update', $student), $this->studentPayload([
            'full_name' => 'Budi Santoso Revisi',
        ]));

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHasNoErrors();

        $this->assertSame('Budi Santoso Revisi', $student->fresh()->full_name);
    }

    public function test_student_can_be_linked_to_multiple_guardians(): void
    {
        $admin = $this->userWithRole('admin');
        $father = Guardian::factory()->create();
        $mother = Guardian::factory()->create();

        $response = $this->actingAs($admin)->post(route('students.store'), $this->studentPayload([
            'guardians' => [
                ['id' => $father->id, 'relationship' => 'Ayah', 'is_primary' => 1],
                ['id' => $mother->id, 'relationship' => 'Ibu', 'is_primary' => 0],
            ],
        ]));

        $response->assertSessionHasNoErrors();

        $student = Student::where('nis', '24001')->firstOrFail();

        $this->assertCount(2, $student->guardians);
        $this->assertTrue($student->guardians->firstWhere('id', $father->id)->pivot->is_primary);
        $this->assertFalse($student->guardians->firstWhere('id', $mother->id)->pivot->is_primary);
    }

    public function test_guardian_can_be_linked_to_multiple_students(): void
    {
        $admin = $this->userWithRole('admin');
        $guardian = Guardian::factory()->create(['full_name' => 'Wali Bersama']);

        $first = $this->actingAs($admin)->post(route('students.store'), $this->studentPayload([
            'nis' => '24001',
            'nisn' => '0072123456',
            'guardians' => [
                ['id' => $guardian->id, 'relationship' => 'Ayah', 'is_primary' => 1],
            ],
        ]));

        $second = $this->actingAs($admin)->post(route('students.store'), $this->studentPayload([
            'nis' => '24002',
            'nisn' => '0072123457',
            'full_name' => 'Ani Lestari',
            'guardians' => [
                ['id' => $guardian->id, 'relationship' => 'Ayah', 'is_primary' => 1],
            ],
        ]));

        $first->assertSessionHasNoErrors();
        $second->assertSessionHasNoErrors();

        $this->assertSame(2, $guardian->fresh()->students()->count());
        $this->assertSame(2, $guardian->fresh()->students->pluck('id')->unique()->count());
    }

    public function test_duplicate_student_guardian_relation_is_deduplicated(): void
    {
        $admin = $this->userWithRole('admin');
        $guardian = Guardian::factory()->create();

        $response = $this->actingAs($admin)->post(route('students.store'), $this->studentPayload([
            'guardians' => [
                ['id' => $guardian->id, 'relationship' => 'Ayah', 'is_primary' => 1],
                ['id' => $guardian->id, 'relationship' => 'Ibu', 'is_primary' => 0],
            ],
        ]));

        $response->assertSessionHasNoErrors();

        $student = Student::where('nis', '24001')->firstOrFail();

        $this->assertCount(1, $student->guardians);
        $this->assertSame(1, \DB::table('student_guardians')->where('student_id', $student->id)->count());
    }

    public function test_admin_can_deactivate_a_student(): void
    {
        $student = Student::factory()->create(['status' => 'active']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->patch(route('students.deactivate', $student));

        $response->assertRedirect(route('students.index'));
        $this->assertSame('inactive', $student->fresh()->status);
    }

    public function test_student_list_can_be_searched_by_nis_and_status(): void
    {
        Student::factory()->create(['nis' => '24001', 'full_name' => 'Budi Santoso']);
        Student::factory()->create(['nis' => '24002', 'full_name' => 'Citra Dewi', 'status' => 'inactive']);
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->get(route('students.index', ['q' => '24001']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Dewi');

        $this->actingAs($admin)
            ->get(route('students.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Citra Dewi')
            ->assertDontSee('Budi Santoso');
    }

    public function test_admin_can_create_and_update_a_guardian(): void
    {
        $admin = $this->userWithRole('admin');

        $create = $this->actingAs($admin)->post(route('guardians.store'), [
            'full_name' => 'Ahmad Fauzi',
            'phone' => '081200000001',
            'email' => 'ahmad@example.test',
            'address' => 'Jl. Baru No. 5',
            'status' => 'active',
        ]);

        $create->assertRedirect(route('guardians.index'));
        $create->assertSessionHasNoErrors();

        $guardian = Guardian::where('email', 'ahmad@example.test')->firstOrFail();

        $update = $this->actingAs($admin)->put(route('guardians.update', $guardian), [
            'full_name' => 'Ahmad Fauzi Revisi',
            'phone' => '081200000002',
            'email' => 'ahmad@example.test',
            'address' => 'Jl. Baru No. 6',
            'status' => 'inactive',
        ]);

        $update->assertRedirect(route('guardians.index'));
        $update->assertSessionHasNoErrors();

        $this->assertSame('Ahmad Fauzi Revisi', $guardian->fresh()->full_name);
        $this->assertSame('inactive', $guardian->fresh()->status);
    }

    public function test_guardian_email_must_be_unique(): void
    {
        Guardian::factory()->create(['email' => 'wali@example.test']);
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('guardians.create'))
            ->post(route('guardians.store'), [
                'full_name' => 'Wali Lain',
                'email' => 'wali@example.test',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('guardians.create'));
        $response->assertSessionHasErrors('email');
    }

    public function test_guardian_with_linked_students_cannot_be_deleted(): void
    {
        $admin = $this->userWithRole('admin');
        $guardian = Guardian::factory()->create();
        $student = Student::factory()->create();
        $student->guardians()->attach($guardian, ['relationship' => 'Ayah', 'is_primary' => true]);

        $response = $this->actingAs($admin)
            ->from(route('guardians.show', $guardian))
            ->delete(route('guardians.destroy', $guardian));

        $response->assertRedirect(route('guardians.show', $guardian));
        $response->assertSessionHasErrors('guardian');
        $this->assertDatabaseHas('guardians', ['id' => $guardian->id]);
    }

    public function test_guardian_without_students_can_be_deleted(): void
    {
        $admin = $this->userWithRole('admin');
        $guardian = Guardian::factory()->create();

        $response = $this->actingAs($admin)->delete(route('guardians.destroy', $guardian));

        $response->assertRedirect(route('guardians.index'));
        $this->assertSoftDeleted('guardians', ['id' => $guardian->id]);
    }

    public function test_student_detail_shows_linked_guardians(): void
    {
        $admin = $this->userWithRole('admin');
        $student = Student::factory()->create(['full_name' => 'Budi Santoso']);
        $guardian = Guardian::factory()->create(['full_name' => 'Sutrisno']);
        $student->guardians()->attach($guardian, ['relationship' => 'Ayah', 'is_primary' => true]);

        $this->actingAs($admin)
            ->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Sutrisno')
            ->assertSee('Ayah');
    }

    public function test_invalid_student_payload_is_rejected(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('students.create'))
            ->post(route('students.store'), [
                'nis' => '',
                'full_name' => '',
                'gender' => 'X',
                'birth_date' => now()->addDay()->toDateString(),
                'status' => 'unknown',
            ]);

        $response->assertRedirect(route('students.create'));
        $response->assertSessionHasErrors(['nis', 'full_name', 'gender', 'birth_date', 'status']);
    }
}