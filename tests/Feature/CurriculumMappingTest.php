<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Competency;
use App\Models\Curriculum;
use App\Models\CurriculumSubject;
use App\Models\EducationLevel;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurriculumMappingTest extends TestCase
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
    private function curriculumPayload(int $academicYearId, array $overrides = []): array
    {
        return array_merge([
            'academic_year_id' => $academicYearId,
            'name' => 'Kurikulum Operasional Uji',
            'status' => 'draft',
        ], $overrides);
    }

    /** @param array<string, mixed> $overrides */
    private function mappingPayload(
        int $curriculumId,
        int $subjectId,
        int $levelId,
        ?int $competencyId = null,
        array $overrides = []
    ): array {
        return array_merge([
            'curriculum_id' => $curriculumId,
            'subject_id' => $subjectId,
            'competency_id' => $competencyId,
            'education_level_id' => $levelId,
            'weekly_hours' => '4',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_curriculum_and_mapping_pages(): void
    {
        $this->get(route('curricula.index'))->assertRedirect(route('login'));
        $this->get(route('curricula.create'))->assertRedirect(route('login'));
        $this->get(route('curriculum-subjects.index'))->assertRedirect(route('login'));
        $this->get(route('curriculum-subjects.create'))->assertRedirect(route('login'));
    }

    public function test_teacher_role_cannot_access_curriculum_mapping(): void
    {
        $curriculum = Curriculum::factory()->create();
        $mapping = CurriculumSubject::factory()->create(['curriculum_id' => $curriculum->id]);
        $teacher = $this->userWithRole('teacher');

        $this->actingAs($teacher)->get(route('curricula.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('curricula.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('curricula.show', $curriculum))->assertForbidden();
        $this->actingAs($teacher)->get(route('curricula.edit', $curriculum))->assertForbidden();
        $this->actingAs($teacher)->post(route('curricula.store'), $this->curriculumPayload($curriculum->academic_year_id))->assertForbidden();
        $this->actingAs($teacher)->put(route('curricula.update', $curriculum), $this->curriculumPayload($curriculum->academic_year_id))->assertForbidden();
        $this->actingAs($teacher)->delete(route('curricula.destroy', $curriculum))->assertForbidden();

        $this->actingAs($teacher)->get(route('curriculum-subjects.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('curriculum-subjects.create'))->assertForbidden();
        $this->actingAs($teacher)->get(route('curriculum-subjects.edit', $mapping))->assertForbidden();
        $this->actingAs($teacher)->post(route('curriculum-subjects.store'), $this->mappingPayload(
            $curriculum->id,
            $mapping->subject_id,
            $mapping->education_level_id
        ))->assertForbidden();
        $this->actingAs($teacher)->put(route('curriculum-subjects.update', $mapping), $this->mappingPayload(
            $curriculum->id,
            $mapping->subject_id,
            $mapping->education_level_id
        ))->assertForbidden();
        $this->actingAs($teacher)->delete(route('curriculum-subjects.destroy', $mapping))->assertForbidden();

        $this->assertDatabaseHas('curricula', ['id' => $curriculum->id, 'name' => $curriculum->name]);
        $this->assertDatabaseHas('curriculum_subjects', ['id' => $mapping->id]);
    }

    public function test_principal_and_curriculum_can_view_but_cannot_mutate_curricula_or_mappings(): void
    {
        $curriculum = Curriculum::factory()->create(['name' => 'Kurikulum Pandangan']);
        $mapping = CurriculumSubject::factory()->create(['curriculum_id' => $curriculum->id]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('curricula.index'))->assertOk()->assertSee('Kurikulum Pandangan');
            $this->actingAs($user)->get(route('curricula.show', $curriculum))->assertOk()->assertSee('Kurikulum Pandangan');
            $this->actingAs($user)->get(route('curriculum-subjects.index'))->assertOk();

            $this->actingAs($user)->get(route('curricula.create'))->assertForbidden();
            $this->actingAs($user)->get(route('curricula.edit', $curriculum))->assertForbidden();
            $this->actingAs($user)->post(route('curricula.store'), $this->curriculumPayload($curriculum->academic_year_id))->assertForbidden();
            $this->actingAs($user)->put(route('curricula.update', $curriculum), $this->curriculumPayload($curriculum->academic_year_id))->assertForbidden();
            $this->actingAs($user)->delete(route('curricula.destroy', $curriculum))->assertForbidden();

            $this->actingAs($user)->get(route('curriculum-subjects.create'))->assertForbidden();
            $this->actingAs($user)->get(route('curriculum-subjects.edit', $mapping))->assertForbidden();
            $this->actingAs($user)->post(route('curriculum-subjects.store'), $this->mappingPayload(
                $curriculum->id,
                $mapping->subject_id,
                $mapping->education_level_id
            ))->assertForbidden();
            $this->actingAs($user)->put(route('curriculum-subjects.update', $mapping), $this->mappingPayload(
                $curriculum->id,
                $mapping->subject_id,
                $mapping->education_level_id
            ))->assertForbidden();
            $this->actingAs($user)->delete(route('curriculum-subjects.destroy', $mapping))->assertForbidden();
        }

        $this->assertDatabaseCount('curricula', 1);
        $this->assertDatabaseCount('curriculum_subjects', 1);
        $this->assertDatabaseHas('curricula', ['id' => $curriculum->id, 'name' => 'Kurikulum Pandangan']);
    }

    public function test_admin_can_manage_curricula(): void
    {
        $admin = $this->userWithRole('admin');
        $academicYear = AcademicYear::factory()->create(['name' => '2026/2027']);

        $this->actingAs($admin)
            ->post(route('curricula.store'), $this->curriculumPayload($academicYear->id))
            ->assertRedirect(route('curricula.index'))
            ->assertSessionHasNoErrors();

        $curriculum = Curriculum::where('name', 'Kurikulum Operasional Uji')->firstOrFail();

        $this->assertDatabaseHas('curricula', [
            'id' => $curriculum->id,
            'academic_year_id' => $academicYear->id,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->get(route('curricula.edit', $curriculum))
            ->assertOk()
            ->assertSee('Kurikulum Operasional Uji');

        $this->actingAs($admin)
            ->put(route('curricula.update', $curriculum), $this->curriculumPayload($academicYear->id, [
                'name' => 'Kurikulum Operasional Revisi',
                'status' => 'active',
            ]))
            ->assertRedirect(route('curricula.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('curricula', [
            'id' => $curriculum->id,
            'name' => 'Kurikulum Operasional Revisi',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('curricula.show', $curriculum))
            ->assertOk()
            ->assertSee('Kurikulum Operasional Revisi')
            ->assertSee($academicYear->name);

        $this->actingAs($admin)
            ->delete(route('curricula.destroy', $curriculum))
            ->assertRedirect(route('curricula.index'));

        $this->assertDatabaseMissing('curricula', ['id' => $curriculum->id]);
    }

    public function test_curriculum_fields_are_validated(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('curricula.create'))
            ->post(route('curricula.store'), [
                'academic_year_id' => 999999,
                'name' => '',
                'status' => 'unknown',
            ])
            ->assertRedirect(route('curricula.create'))
            ->assertSessionHasErrors(['academic_year_id', 'name', 'status']);

        $this->assertDatabaseCount('curricula', 0);
    }

    public function test_admin_can_manage_curriculum_mappings(): void
    {
        $admin = $this->userWithRole('admin');
        $curriculum = Curriculum::factory()->create();
        $subject = Subject::factory()->create(['code' => 'MTK', 'name' => 'Matematika']);
        $level = EducationLevel::factory()->create(['code' => 'X']);
        $competency = Competency::factory()->create(['name' => 'Rekayasa Perangkat Lunak']);

        $this->actingAs($admin)
            ->get(route('curriculum-subjects.create'))
            ->assertOk()
            ->assertSee('Tambah Mapping Mata Pelajaran');

        $this->actingAs($admin)
            ->post(route('curriculum-subjects.store'), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id,
                $competency->id,
                ['weekly_hours' => '6']
            ))
            ->assertRedirect(route('curricula.show', $curriculum))
            ->assertSessionHasNoErrors();

        $mapping = CurriculumSubject::where('curriculum_id', $curriculum->id)->firstOrFail();

        $this->assertDatabaseHas('curriculum_subjects', [
            'id' => $mapping->id,
            'curriculum_id' => $curriculum->id,
            'subject_id' => $subject->id,
            'competency_id' => $competency->id,
            'education_level_id' => $level->id,
            'weekly_hours' => 6,
        ]);

        $this->actingAs($admin)
            ->get(route('curricula.show', $curriculum))
            ->assertOk()
            ->assertSee('Matematika')
            ->assertSee('6');

        $this->actingAs($admin)
            ->get(route('curriculum-subjects.edit', $mapping))
            ->assertOk()
            ->assertSee('Ubah Mapping Mata Pelajaran');

        $this->actingAs($admin)
            ->put(route('curriculum-subjects.update', $mapping), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id,
                null,
                ['weekly_hours' => '5']
            ))
            ->assertRedirect(route('curricula.show', $curriculum))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('curriculum_subjects', [
            'id' => $mapping->id,
            'competency_id' => null,
            'weekly_hours' => 5,
        ]);

        $this->actingAs($admin)
            ->get(route('curriculum-subjects.index'))
            ->assertOk()
            ->assertSee('Matematika')
            ->assertSee($curriculum->name);

        $this->actingAs($admin)
            ->delete(route('curriculum-subjects.destroy', $mapping))
            ->assertRedirect(route('curricula.show', $curriculum));

        $this->assertDatabaseMissing('curriculum_subjects', ['id' => $mapping->id]);
    }

    public function test_weekly_hours_are_validated(): void
    {
        $admin = $this->userWithRole('admin');
        $curriculum = Curriculum::factory()->create();
        $subject = Subject::factory()->create();
        $level = EducationLevel::factory()->create();

        foreach ([null, '0', '-1', 'abc', 1.5, '41'] as $invalidHours) {
            $this->actingAs($admin)
                ->from(route('curriculum-subjects.create'))
                ->post(route('curriculum-subjects.store'), $this->mappingPayload(
                    $curriculum->id,
                    $subject->id,
                    $level->id,
                    null,
                    ['weekly_hours' => $invalidHours]
                ))
                ->assertRedirect(route('curriculum-subjects.create'))
                ->assertSessionHasErrors('weekly_hours');
        }

        $this->assertDatabaseCount('curriculum_subjects', 0);

        $this->actingAs($admin)
            ->post(route('curriculum-subjects.store'), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id,
                null,
                ['weekly_hours' => '1']
            ))
            ->assertRedirect(route('curricula.show', $curriculum))
            ->assertSessionHasNoErrors();

        $mapping = CurriculumSubject::firstOrFail();

        $this->actingAs($admin)
            ->from(route('curriculum-subjects.edit', $mapping))
            ->put(route('curriculum-subjects.update', $mapping), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id,
                null,
                ['weekly_hours' => '0']
            ))
            ->assertRedirect(route('curriculum-subjects.edit', $mapping))
            ->assertSessionHasErrors('weekly_hours');

        $this->assertDatabaseHas('curriculum_subjects', [
            'id' => $mapping->id,
            'weekly_hours' => 1,
        ]);
    }

    public function test_mapping_foreign_keys_are_validated(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('curriculum-subjects.create'))
            ->post(route('curriculum-subjects.store'), [
                'curriculum_id' => 999999,
                'subject_id' => 999999,
                'competency_id' => 999999,
                'education_level_id' => 999999,
                'weekly_hours' => '3',
            ])
            ->assertRedirect(route('curriculum-subjects.create'))
            ->assertSessionHasErrors([
                'curriculum_id',
                'subject_id',
                'competency_id',
                'education_level_id',
            ]);

        $this->assertDatabaseCount('curriculum_subjects', 0);
    }

    public function test_duplicate_mapping_is_prevented(): void
    {
        $admin = $this->userWithRole('admin');
        $curriculum = Curriculum::factory()->create();
        $subject = Subject::factory()->create(['code' => 'MTK', 'name' => 'Matematika']);
        $level = EducationLevel::factory()->create(['code' => 'X']);
        $otherLevel = EducationLevel::factory()->create(['code' => 'XI']);
        $competency = Competency::factory()->create();

        $payload = $this->mappingPayload($curriculum->id, $subject->id, $level->id);

        $this->actingAs($admin)
            ->post(route('curriculum-subjects.store'), $payload)
            ->assertRedirect(route('curricula.show', $curriculum))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->from(route('curriculum-subjects.create'))
            ->post(route('curriculum-subjects.store'), $payload)
            ->assertRedirect(route('curriculum-subjects.create'))
            ->assertSessionHasErrors('subject_id');

        $this->assertDatabaseCount('curriculum_subjects', 1);

        $this->actingAs($admin)
            ->post(route('curriculum-subjects.store'), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id,
                $competency->id
            ))
            ->assertRedirect(route('curricula.show', $curriculum))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('curriculum_subjects', 2);

        $this->actingAs($admin)
            ->from(route('curriculum-subjects.create'))
            ->post(route('curriculum-subjects.store'), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id,
                $competency->id
            ))
            ->assertRedirect(route('curriculum-subjects.create'))
            ->assertSessionHasErrors('subject_id');

        $this->assertDatabaseCount('curriculum_subjects', 2);

        $this->actingAs($admin)
            ->post(route('curriculum-subjects.store'), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $otherLevel->id
            ))
            ->assertRedirect(route('curricula.show', $curriculum))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('curriculum_subjects', 3);

        $firstMapping = CurriculumSubject::whereNull('competency_id')->where('education_level_id', $level->id)->firstOrFail();
        $secondMapping = CurriculumSubject::whereNotNull('competency_id')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('curriculum-subjects.edit', $secondMapping))
            ->put(route('curriculum-subjects.update', $secondMapping), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id
            ))
            ->assertRedirect(route('curriculum-subjects.edit', $secondMapping))
            ->assertSessionHasErrors('subject_id');

        $this->assertDatabaseHas('curriculum_subjects', [
            'id' => $secondMapping->id,
            'competency_id' => $competency->id,
        ]);

        $this->actingAs($admin)
            ->put(route('curriculum-subjects.update', $firstMapping), $this->mappingPayload(
                $curriculum->id,
                $subject->id,
                $level->id,
                null,
                ['weekly_hours' => '7']
            ))
            ->assertRedirect(route('curricula.show', $curriculum))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('curriculum_subjects', [
            'id' => $firstMapping->id,
            'weekly_hours' => 7,
        ]);
        $this->assertDatabaseCount('curriculum_subjects', 3);
    }

    public function test_mapping_index_supports_filters_and_education_level_in_use_cannot_be_deleted(): void
    {
        $admin = $this->userWithRole('admin');
        $curriculum = Curriculum::factory()->create(['name' => 'Kurikulum Filter']);
        $subject = Subject::factory()->create(['code' => 'FIS', 'name' => 'Fisika Terapan']);
        $level = EducationLevel::factory()->create(['code' => 'XII', 'name' => 'Kelas Dua Belas']);
        $mapping = CurriculumSubject::factory()->create([
            'curriculum_id' => $curriculum->id,
            'subject_id' => $subject->id,
            'education_level_id' => $level->id,
            'weekly_hours' => 3,
        ]);

        $this->actingAs($admin)
            ->get(route('curriculum-subjects.index', ['q' => 'Fisika']))
            ->assertOk()
            ->assertSee('Fisika Terapan');

        $this->actingAs($admin)
            ->get(route('curriculum-subjects.index', ['curriculum_id' => $curriculum->id, 'education_level_id' => $level->id]))
            ->assertOk()
            ->assertSee('Fisika Terapan');

        $this->actingAs($admin)
            ->from(route('education-levels.index'))
            ->delete(route('education-levels.destroy', $level))
            ->assertRedirect(route('education-levels.index'))
            ->assertSessionHasErrors('education_level');

        $this->assertDatabaseHas('education_levels', ['id' => $level->id]);
        $this->assertDatabaseHas('curriculum_subjects', ['id' => $mapping->id]);
    }

    public function test_database_unique_constraint_prevents_duplicate_competency_mapping(): void
    {
        $curriculum = Curriculum::factory()->create();
        $subject = Subject::factory()->create();
        $level = EducationLevel::factory()->create();
        $competency = Competency::factory()->create();

        $attributes = [
            'curriculum_id' => $curriculum->id,
            'subject_id' => $subject->id,
            'competency_id' => $competency->id,
            'education_level_id' => $level->id,
            'weekly_hours' => 4,
        ];

        CurriculumSubject::factory()->create($attributes);

        $this->expectException(QueryException::class);
        CurriculumSubject::factory()->create($attributes);
    }
}
