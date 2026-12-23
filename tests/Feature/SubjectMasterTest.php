<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Curriculum;
use App\Models\CurriculumSubject;
use App\Models\EducationLevel;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectMasterTest extends TestCase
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
    private function subjectPayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'MTK',
            'name' => 'Matematika',
            'subject_group' => 'Muatan Nasional',
            'description' => 'Matematika umum tingkat menengah.',
            'status' => '1',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_subject_pages(): void
    {
        $this->get(route('subjects.index'))->assertRedirect(route('login'));
        $this->get(route('subjects.create'))->assertRedirect(route('login'));
    }

    public function test_teacher_role_cannot_access_subject_master(): void
    {
        $subject = Subject::factory()->create();
        $teacher = $this->userWithRole('teacher');

        $this->actingAs($teacher)->get(route('subjects.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('subjects.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('subjects.edit', $subject))->assertForbidden();
        $this->actingAs($teacher)->post(route('subjects.store'), $this->subjectPayload())->assertForbidden();
        $this->actingAs($teacher)->put(route('subjects.update', $subject), $this->subjectPayload())->assertForbidden();
        $this->actingAs($teacher)->patch(route('subjects.deactivate', $subject))->assertForbidden();
        $this->actingAs($teacher)->delete(route('subjects.destroy', $subject))->assertForbidden();

        $this->assertDatabaseMissing('subjects', ['code' => 'MTK']);
        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'status' => 1]);
    }

    public function test_principal_and_curriculum_can_view_subjects_but_cannot_mutate(): void
    {
        $subject = Subject::factory()->create(['name' => 'Matematika', 'status' => true]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('subjects.index'))
                ->assertOk()
                ->assertSee('Matematika');

            $this->actingAs($user)->get(route('subjects.create'))->assertForbidden();
            $this->actingAs($user)->get(route('subjects.edit', $subject))->assertForbidden();
            $this->actingAs($user)->post(route('subjects.store'), $this->subjectPayload())->assertForbidden();
            $this->actingAs($user)->put(route('subjects.update', $subject), $this->subjectPayload())->assertForbidden();
            $this->actingAs($user)->patch(route('subjects.deactivate', $subject))->assertForbidden();
            $this->actingAs($user)->delete(route('subjects.destroy', $subject))->assertForbidden();
        }

        $this->assertDatabaseMissing('subjects', ['code' => 'MTK']);
        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'status' => 1]);
    }

    public function test_admin_can_manage_subjects(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('subjects.store'), $this->subjectPayload())
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasNoErrors();

        $subject = Subject::where('code', 'MTK')->firstOrFail();

        $this->assertDatabaseHas('subjects', [
            'id' => $subject->id,
            'name' => 'Matematika',
            'subject_group' => 'Muatan Nasional',
            'status' => 1,
        ]);

        $this->actingAs($admin)
            ->put(route('subjects.update', $subject), $this->subjectPayload([
                'name' => 'Matematika Terapan',
                'subject_group' => 'Muatan Peminatan Kejuruan',
                'status' => '0',
            ]))
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('subjects', [
            'id' => $subject->id,
            'name' => 'Matematika Terapan',
            'subject_group' => 'Muatan Peminatan Kejuruan',
            'status' => 0,
        ]);

        $this->actingAs($admin)
            ->patch(route('subjects.deactivate', $subject))
            ->assertRedirect(route('subjects.index'));

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'status' => 0]);

        $this->actingAs($admin)
            ->delete(route('subjects.destroy', $subject))
            ->assertRedirect(route('subjects.index'));

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }

    public function test_subject_fields_are_validated(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('subjects.create'))
            ->post(route('subjects.store'), [
                'code' => '',
                'name' => '',
                'subject_group' => str_repeat('a', 101),
                'status' => '9',
            ])
            ->assertRedirect(route('subjects.create'))
            ->assertSessionHasErrors(['code', 'name', 'subject_group', 'status']);

        $this->assertDatabaseCount('subjects', 0);
    }

    public function test_unique_subject_code_is_enforced_on_create_and_update(): void
    {
        $admin = $this->userWithRole('admin');
        Subject::factory()->create(['code' => 'MTK', 'name' => 'Matematika']);
        $other = Subject::factory()->create(['code' => 'BIND', 'name' => 'Bahasa Indonesia']);

        $this->actingAs($admin)
            ->from(route('subjects.create'))
            ->post(route('subjects.store'), $this->subjectPayload())
            ->assertRedirect(route('subjects.create'))
            ->assertSessionHasErrors('code');

        $this->actingAs($admin)
            ->from(route('subjects.edit', $other))
            ->put(route('subjects.update', $other), $this->subjectPayload(['code' => 'MTK']))
            ->assertRedirect(route('subjects.edit', $other))
            ->assertSessionHasErrors('code');

        $this->assertDatabaseCount('subjects', 2);
        $this->assertDatabaseHas('subjects', ['id' => $other->id, 'code' => 'BIND']);

        $this->actingAs($admin)
            ->put(route('subjects.update', $other), $this->subjectPayload(['code' => 'BIND', 'name' => 'Bahasa Indonesia Wajib']))
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('subjects', ['id' => $other->id, 'name' => 'Bahasa Indonesia Wajib']);
    }

    public function test_subject_index_supports_search_group_and_status_filters(): void
    {
        $admin = $this->userWithRole('admin');
        Subject::factory()->create(['code' => 'ALJ', 'name' => 'Aljabar Linear', 'subject_group' => 'Muatan Nasional', 'status' => true]);
        Subject::factory()->create(['code' => 'TBO', 'name' => 'Tata Boga Nusantara', 'subject_group' => 'Muatan Peminatan Kejuruan', 'status' => false]);

        $this->actingAs($admin)
            ->get(route('subjects.index', ['q' => 'Aljabar']))
            ->assertOk()
            ->assertSee('Aljabar Linear')
            ->assertDontSee('Tata Boga Nusantara');

        $this->actingAs($admin)
            ->get(route('subjects.index', ['subject_group' => 'Muatan Peminatan Kejuruan']))
            ->assertOk()
            ->assertSee('Tata Boga Nusantara')
            ->assertDontSee('Aljabar Linear');

        $this->actingAs($admin)
            ->get(route('subjects.index', ['status' => '0']))
            ->assertOk()
            ->assertSee('Tata Boga Nusantara')
            ->assertDontSee('Aljabar Linear');
    }

    public function test_referenced_subject_cannot_be_hard_deleted_through_ui(): void
    {
        $admin = $this->userWithRole('admin');
        $subject = Subject::factory()->create(['name' => 'Matematika']);
        $academicYear = AcademicYear::factory()->create();
        $level = EducationLevel::factory()->create();
        $curriculum = Curriculum::create([
            'academic_year_id' => $academicYear->id,
            'name' => 'Kurikulum Uji',
            'status' => 'draft',
        ]);

        CurriculumSubject::create([
            'curriculum_id' => $curriculum->id,
            'subject_id' => $subject->id,
            'competency_id' => null,
            'education_level_id' => $level->id,
            'weekly_hours' => 4,
        ]);

        $this->actingAs($admin)
            ->get(route('subjects.index'))
            ->assertOk()
            ->assertSee('Matematika');

        $this->actingAs($admin)
            ->from(route('subjects.index'))
            ->delete(route('subjects.destroy', $subject))
            ->assertRedirect(route('subjects.index'))
            ->assertSessionHasErrors('subject');

        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);

        $this->actingAs($admin)
            ->patch(route('subjects.deactivate', $subject))
            ->assertRedirect(route('subjects.index'));

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'status' => 0]);
        $this->assertDatabaseHas('curriculum_subjects', ['subject_id' => $subject->id]);
        $this->assertSame(0, Subject::active()->count());
        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'status' => 0]);
    }
}
