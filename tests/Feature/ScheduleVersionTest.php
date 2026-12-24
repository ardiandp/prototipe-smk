<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ScheduleConfig;
use App\Models\ScheduleVersion;
use App\Models\Semester;
use App\Models\User;
use Database\Seeders\AcademicYearSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\ScheduleConfigSeeder;
use Database\Seeders\SemesterSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleVersionTest extends TestCase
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

    /**
     * @return array{0: AcademicYear, 1: Semester}
     */
    private function period(string $yearName = '2026/2027', string $semesterName = 'Ganjil'): array
    {
        $academicYear = AcademicYear::factory()->create([
            'name' => $yearName,
            'status' => 'active',
        ]);
        $semester = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'name' => $semesterName,
            'status' => 'active',
        ]);

        return [$academicYear, $semester];
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function configPayload(array $overrides = []): array
    {
        return array_merge([
            'academic_year_id' => null,
            'semester_id' => null,
            'name' => 'Jadwal Pelajaran Reguler',
            'status' => 'active',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function versionPayload(ScheduleConfig $scheduleConfig, array $overrides = []): array
    {
        return array_merge([
            'schedule_config_id' => $scheduleConfig->id,
            'version_number' => 1,
            'notes' => 'Draft awal penyusunan jadwal.',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_schedule_version_pages(): void
    {
        [$academicYear, $semester] = $this->period();
        $scheduleConfig = ScheduleConfig::factory()->create([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
        ]);
        $scheduleVersion = ScheduleVersion::factory()->create([
            'schedule_config_id' => $scheduleConfig->id,
            'version_number' => 1,
        ]);

        $this->get(route('schedule-configs.index'))->assertRedirect(route('login'));
        $this->get(route('schedule-configs.create'))->assertRedirect(route('login'));
        $this->get(route('schedule-configs.show', $scheduleConfig))->assertRedirect(route('login'));
        $this->get(route('schedule-configs.edit', $scheduleConfig))->assertRedirect(route('login'));
        $this->post(route('schedule-configs.store'), $this->configPayload([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
        ]))->assertRedirect(route('login'));
        $this->put(route('schedule-configs.update', $scheduleConfig), $this->configPayload([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
        ]))->assertRedirect(route('login'));
        $this->delete(route('schedule-configs.destroy', $scheduleConfig))->assertRedirect(route('login'));

        $this->get(route('schedule-versions.index'))->assertRedirect(route('login'));
        $this->get(route('schedule-versions.create'))->assertRedirect(route('login'));
        $this->get(route('schedule-versions.edit', $scheduleVersion))->assertRedirect(route('login'));
        $this->post(route('schedule-versions.store'), $this->versionPayload($scheduleConfig))->assertRedirect(route('login'));
        $this->put(route('schedule-versions.update', $scheduleVersion), $this->versionPayload($scheduleConfig))->assertRedirect(route('login'));
        $this->delete(route('schedule-versions.destroy', $scheduleVersion))->assertRedirect(route('login'));

        $this->assertDatabaseCount('schedule_configs', 1);
        $this->assertDatabaseCount('schedule_versions', 1);
    }

    public function test_teacher_and_homeroom_teacher_cannot_access_schedule_versions(): void
    {
        [$academicYear, $semester] = $this->period();
        $scheduleConfig = ScheduleConfig::factory()->create([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'name' => 'Jadwal Asli',
        ]);
        $scheduleVersion = ScheduleVersion::factory()->create([
            'schedule_config_id' => $scheduleConfig->id,
            'version_number' => 1,
            'notes' => 'Catatan asli',
        ]);

        foreach (['teacher', 'homeroom_teacher'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('schedule-configs.index'))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-configs.create'))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-configs.show', $scheduleConfig))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-configs.edit', $scheduleConfig))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-configs.store'), $this->configPayload([
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester->id,
                    'name' => 'Jadwal Guru',
                ]))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('schedule-configs.update', $scheduleConfig), $this->configPayload([
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester->id,
                    'name' => 'Diubah Guru',
                ]))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('schedule-configs.destroy', $scheduleConfig))->assertForbidden();

            $this->actingAs($user)->get(route('schedule-versions.index'))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-versions.create'))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-versions.edit', $scheduleVersion))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-versions.store'), $this->versionPayload($scheduleConfig, ['version_number' => 2]))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('schedule-versions.update', $scheduleVersion), $this->versionPayload($scheduleConfig, ['notes' => 'Diubah guru']))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('schedule-versions.destroy', $scheduleVersion))->assertForbidden();
        }

        $this->assertDatabaseHas('schedule_configs', [
            'id' => $scheduleConfig->id,
            'name' => 'Jadwal Asli',
        ]);
        $this->assertDatabaseHas('schedule_versions', [
            'id' => $scheduleVersion->id,
            'notes' => 'Catatan asli',
        ]);
        $this->assertDatabaseCount('schedule_configs', 1);
        $this->assertDatabaseCount('schedule_versions', 1);
    }

    public function test_principal_and_curriculum_can_view_but_cannot_mutate_schedule_versions(): void
    {
        [$academicYear, $semester] = $this->period();
        $creator = User::factory()->create(['name' => 'Pembuat Jadwal']);
        $scheduleConfig = ScheduleConfig::factory()->create([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'name' => 'Jadwal Kurikulum View',
            'status' => 'active',
        ]);
        $scheduleVersion = ScheduleVersion::factory()->create([
            'schedule_config_id' => $scheduleConfig->id,
            'version_number' => 1,
            'created_by' => $creator->id,
            'notes' => 'Catatan tampil di daftar',
        ]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('schedule-configs.index'))
                ->assertOk()
                ->assertSee('Jadwal Kurikulum View')
                ->assertSee('1 versi');

            $this->actingAs($user)
                ->get(route('schedule-configs.show', $scheduleConfig))
                ->assertOk()
                ->assertSee('Jadwal Kurikulum View')
                ->assertSee('v1')
                ->assertSee('Pembuat Jadwal')
                ->assertSee('Catatan tampil di daftar');

            $this->actingAs($user)
                ->get(route('schedule-versions.index'))
                ->assertOk()
                ->assertSee('v1')
                ->assertSee('Catatan tampil di daftar');

            $this->actingAs($user)->get(route('schedule-configs.create'))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-configs.edit', $scheduleConfig))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-configs.store'), $this->configPayload([
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester->id,
                    'name' => 'Jadwal Baru Readonly',
                ]))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('schedule-configs.update', $scheduleConfig), $this->configPayload([
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester->id,
                    'name' => 'Diubah Readonly',
                ]))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('schedule-configs.destroy', $scheduleConfig))->assertForbidden();

            $this->actingAs($user)->get(route('schedule-versions.create'))->assertForbidden();
            $this->actingAs($user)->get(route('schedule-versions.edit', $scheduleVersion))->assertForbidden();
            $this->actingAs($user)
                ->post(route('schedule-versions.store'), $this->versionPayload($scheduleConfig, ['version_number' => 2]))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('schedule-versions.update', $scheduleVersion), $this->versionPayload($scheduleConfig, ['notes' => 'Diubah readonly']))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('schedule-versions.destroy', $scheduleVersion))->assertForbidden();
        }

        $this->assertDatabaseHas('schedule_configs', [
            'id' => $scheduleConfig->id,
            'name' => 'Jadwal Kurikulum View',
        ]);
        $this->assertDatabaseHas('schedule_versions', [
            'id' => $scheduleVersion->id,
            'notes' => 'Catatan tampil di daftar',
        ]);
        $this->assertDatabaseCount('schedule_configs', 1);
        $this->assertDatabaseCount('schedule_versions', 1);
    }

    public function test_admin_can_manage_schedule_config_and_initial_draft_version(): void
    {
        $admin = $this->userWithRole('admin');
        [$academicYear, $semester] = $this->period();

        $this->actingAs($admin)
            ->post(route('schedule-configs.store'), $this->configPayload([
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semester->id,
                'name' => 'Jadwal Pelajaran Reguler',
                'status' => 'active',
            ]))
            ->assertRedirect(route('schedule-configs.index'))
            ->assertSessionHasNoErrors();

        $scheduleConfig = ScheduleConfig::query()->firstOrFail();

        $this->assertDatabaseHas('schedule_configs', [
            'id' => $scheduleConfig->id,
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'name' => 'Jadwal Pelajaran Reguler',
            'status' => 'active',
        ]);

        $scheduleVersion = ScheduleVersion::query()->firstOrFail();

        $this->assertDatabaseHas('schedule_versions', [
            'id' => $scheduleVersion->id,
            'schedule_config_id' => $scheduleConfig->id,
            'version_number' => 1,
            'status' => 'draft',
            'created_by' => $admin->id,
            'published_by' => null,
            'published_at' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('schedule-configs.index'))
            ->assertOk()
            ->assertSee('Jadwal Pelajaran Reguler')
            ->assertSee('1 versi')
            ->assertSee('Terbaru: v1');

        $this->actingAs($admin)
            ->get(route('schedule-configs.show', $scheduleConfig))
            ->assertOk()
            ->assertSee('Jadwal Pelajaran Reguler')
            ->assertSee('v1')
            ->assertSee('Draft')
            ->assertSee($admin->name);

        $this->actingAs($admin)
            ->get(route('schedule-versions.create', ['schedule_config_id' => $scheduleConfig->id]))
            ->assertOk()
            ->assertSee('Jadwal Pelajaran Reguler')
            ->assertViewHas('suggestedVersionNumber', 2);

        $this->actingAs($admin)
            ->put(route('schedule-configs.update', $scheduleConfig), $this->configPayload([
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semester->id,
                'name' => 'Jadwal Pelajaran Revisi',
                'status' => 'archived',
            ]))
            ->assertRedirect(route('schedule-configs.index'))
            ->assertSessionHasNoErrors();

        $scheduleConfig->refresh();
        $this->assertSame('Jadwal Pelajaran Revisi', $scheduleConfig->name);
        $this->assertSame('archived', $scheduleConfig->status);

        $this->actingAs($admin)
            ->from(route('schedule-configs.show', $scheduleConfig))
            ->delete(route('schedule-configs.destroy', $scheduleConfig))
            ->assertRedirect(route('schedule-configs.show', $scheduleConfig))
            ->assertSessionHasErrors('schedule_config');

        $this->assertDatabaseHas('schedule_configs', ['id' => $scheduleConfig->id]);

        $this->actingAs($admin)
            ->delete(route('schedule-versions.destroy', $scheduleVersion))
            ->assertRedirect(route('schedule-configs.show', $scheduleConfig));

        $this->assertDatabaseMissing('schedule_versions', ['id' => $scheduleVersion->id]);

        $this->actingAs($admin)
            ->delete(route('schedule-configs.destroy', $scheduleConfig))
            ->assertRedirect(route('schedule-configs.index'));

        $this->assertDatabaseMissing('schedule_configs', ['id' => $scheduleConfig->id]);
    }

    public function test_version_numbers_are_unique_per_schedule_config(): void
    {
        $admin = $this->userWithRole('admin');
        $configA = ScheduleConfig::factory()->create(['name' => 'Jadwal A']);
        $configB = ScheduleConfig::factory()->create(['name' => 'Jadwal B']);

        $this->actingAs($admin)
            ->post(route('schedule-versions.store'), $this->versionPayload($configA, [
                'version_number' => 1,
                'notes' => 'Versi pertama A',
            ]))
            ->assertRedirect(route('schedule-configs.show', $configA))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->from(route('schedule-versions.create'))
            ->post(route('schedule-versions.store'), $this->versionPayload($configA, [
                'version_number' => 1,
                'notes' => 'Duplikat A',
            ]))
            ->assertRedirect(route('schedule-versions.create'))
            ->assertSessionHasErrors('version_number');

        $this->actingAs($admin)
            ->post(route('schedule-versions.store'), $this->versionPayload($configB, [
                'version_number' => 1,
                'notes' => 'Versi pertama B',
            ]))
            ->assertRedirect(route('schedule-configs.show', $configB))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('schedule-versions.store'), $this->versionPayload($configA, [
                'version_number' => 2,
                'notes' => 'Versi kedua A',
            ]))
            ->assertRedirect(route('schedule-configs.show', $configA))
            ->assertSessionHasNoErrors();

        $versionOne = ScheduleVersion::query()
            ->where('schedule_config_id', $configA->id)
            ->where('version_number', 1)
            ->firstOrFail();
        $versionTwo = ScheduleVersion::query()
            ->where('schedule_config_id', $configA->id)
            ->where('version_number', 2)
            ->firstOrFail();

        $this->actingAs($admin)
            ->from(route('schedule-versions.edit', $versionTwo))
            ->put(route('schedule-versions.update', $versionTwo), $this->versionPayload($configA, [
                'version_number' => 1,
                'notes' => 'Mencoba menimpa versi 1',
            ]))
            ->assertRedirect(route('schedule-versions.edit', $versionTwo))
            ->assertSessionHasErrors('version_number');

        $this->assertDatabaseHas('schedule_versions', [
            'id' => $versionTwo->id,
            'version_number' => 2,
            'notes' => 'Versi kedua A',
        ]);

        $this->actingAs($admin)
            ->put(route('schedule-versions.update', $versionOne), $this->versionPayload($configA, [
                'version_number' => 1,
                'notes' => '  Catatan versi pertama diperbarui  ',
            ]))
            ->assertRedirect(route('schedule-configs.show', $configA))
            ->assertSessionHasNoErrors();

        $versionOne->refresh();
        $this->assertSame('Catatan versi pertama diperbarui', $versionOne->notes);
        $this->assertSame('draft', $versionOne->status);
        $this->assertDatabaseCount('schedule_versions', 3);
        $this->assertSame(2, $configA->scheduleVersions()->count());
        $this->assertSame(1, $configB->scheduleVersions()->count());
    }

    public function test_database_enforces_unique_version_number_per_config(): void
    {
        $config = ScheduleConfig::factory()->create();
        $creator = User::factory()->create();

        ScheduleVersion::factory()->create([
            'schedule_config_id' => $config->id,
            'version_number' => 1,
            'created_by' => $creator->id,
        ]);

        $this->expectException(QueryException::class);

        ScheduleVersion::factory()->create([
            'schedule_config_id' => $config->id,
            'version_number' => 1,
            'created_by' => $creator->id,
        ]);
    }

    public function test_schedule_config_and_version_fields_are_validated(): void
    {
        $admin = $this->userWithRole('admin');
        [$yearOne, $semesterOne] = $this->period('2025/2026', 'Ganjil');
        $yearTwo = AcademicYear::factory()->create(['name' => '2026/2027']);
        $semesterTwo = Semester::factory()->create([
            'academic_year_id' => $yearTwo->id,
            'name' => 'Genap',
        ]);

        $this->actingAs($admin)
            ->from(route('schedule-configs.create'))
            ->post(route('schedule-configs.store'), [
                'academic_year_id' => 99999,
                'semester_id' => 99999,
                'name' => '',
                'status' => 'published',
            ])
            ->assertRedirect(route('schedule-configs.create'))
            ->assertSessionHasErrors(['academic_year_id', 'semester_id', 'name', 'status']);

        $this->actingAs($admin)
            ->from(route('schedule-configs.create'))
            ->post(route('schedule-configs.store'), $this->configPayload([
                'academic_year_id' => $yearOne->id,
                'semester_id' => $semesterTwo->id,
            ]))
            ->assertRedirect(route('schedule-configs.create'))
            ->assertSessionHasErrors('semester_id');

        $this->actingAs($admin)
            ->from(route('schedule-configs.create'))
            ->post(route('schedule-configs.store'), $this->configPayload([
                'academic_year_id' => $yearOne->id,
                'semester_id' => $semesterOne->id,
                'name' => str_repeat('a', 256),
            ]))
            ->assertRedirect(route('schedule-configs.create'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('schedule_configs', 0);
        $this->assertDatabaseCount('schedule_versions', 0);

        $scheduleConfig = ScheduleConfig::factory()->create([
            'academic_year_id' => $yearOne->id,
            'semester_id' => $semesterOne->id,
        ]);

        $this->actingAs($admin)
            ->from(route('schedule-versions.create'))
            ->post(route('schedule-versions.store'), [
                'schedule_config_id' => 99999,
                'version_number' => 0,
                'notes' => str_repeat('b', 2001),
            ])
            ->assertRedirect(route('schedule-versions.create'))
            ->assertSessionHasErrors(['schedule_config_id', 'version_number', 'notes']);

        $this->actingAs($admin)
            ->from(route('schedule-versions.create'))
            ->post(route('schedule-versions.store'), $this->versionPayload($scheduleConfig, [
                'version_number' => 10000,
            ]))
            ->assertRedirect(route('schedule-versions.create'))
            ->assertSessionHasErrors('version_number');

        $this->actingAs($admin)
            ->from(route('schedule-versions.create'))
            ->post(route('schedule-versions.store'), $this->versionPayload($scheduleConfig, [
                'version_number' => '',
                'notes' => 'Valid notes',
            ]))
            ->assertRedirect(route('schedule-versions.create'))
            ->assertSessionHasErrors('version_number');

        $this->assertDatabaseCount('schedule_versions', 0);
    }

    public function test_schedule_config_and_version_index_support_search_and_filters(): void
    {
        $admin = $this->userWithRole('admin');
        [$yearOne, $semesterOne] = $this->period('2025/2026', 'Ganjil');
        [$yearTwo, $semesterTwo] = $this->period('2026/2027', 'Genap');

        $configOne = ScheduleConfig::factory()->create([
            'academic_year_id' => $yearOne->id,
            'semester_id' => $semesterOne->id,
            'name' => 'Jadwal Reguler Satu',
            'status' => 'active',
        ]);
        $configTwo = ScheduleConfig::factory()->create([
            'academic_year_id' => $yearTwo->id,
            'semester_id' => $semesterTwo->id,
            'name' => 'Jadwal Praktik Dua',
            'status' => 'draft',
        ]);

        $versionOne = ScheduleVersion::factory()->create([
            'schedule_config_id' => $configOne->id,
            'version_number' => 1,
            'status' => 'draft',
            'notes' => 'Catatan reguler',
        ]);
        $versionTwo = ScheduleVersion::factory()->create([
            'schedule_config_id' => $configTwo->id,
            'version_number' => 1,
            'status' => 'review',
            'notes' => 'Catatan praktik',
        ]);

        $this->actingAs($admin)
            ->get(route('schedule-configs.index', ['q' => 'Reguler']))
            ->assertOk()
            ->assertSee('Jadwal Reguler Satu')
            ->assertDontSee('Jadwal Praktik Dua')
            ->assertViewHas('scheduleConfigs', fn ($items) => $items->count() === 1 && $items->first()->is($configOne));

        $this->actingAs($admin)
            ->get(route('schedule-configs.index', ['academic_year_id' => $yearTwo->id]))
            ->assertOk()
            ->assertViewHas('scheduleConfigs', fn ($items) => $items->count() === 1 && $items->first()->is($configTwo));

        $this->actingAs($admin)
            ->get(route('schedule-configs.index', ['semester_id' => $semesterOne->id]))
            ->assertOk()
            ->assertViewHas('scheduleConfigs', fn ($items) => $items->count() === 1 && $items->first()->is($configOne));

        $this->actingAs($admin)
            ->get(route('schedule-configs.index', ['status' => 'active']))
            ->assertOk()
            ->assertViewHas('scheduleConfigs', fn ($items) => $items->count() === 1 && $items->first()->is($configOne));

        $this->actingAs($admin)
            ->get(route('schedule-versions.index', ['q' => 'Praktik']))
            ->assertOk()
            ->assertSee('Catatan praktik')
            ->assertDontSee('Catatan reguler')
            ->assertViewHas('scheduleVersions', fn ($items) => $items->count() === 1 && $items->first()->is($versionTwo));

        $this->actingAs($admin)
            ->get(route('schedule-versions.index', ['schedule_config_id' => $configOne->id]))
            ->assertOk()
            ->assertViewHas('scheduleVersions', fn ($items) => $items->count() === 1 && $items->first()->is($versionOne));

        $this->actingAs($admin)
            ->get(route('schedule-versions.index', ['status' => 'review']))
            ->assertOk()
            ->assertViewHas('scheduleVersions', fn ($items) => $items->count() === 1 && $items->first()->is($versionTwo));
    }

    public function test_schedule_config_seeder_creates_deterministic_config_and_draft_version(): void
    {
        $creator = User::factory()->create([
            'name' => 'Admin Seeder',
            'email' => 'test@example.com',
        ]);

        $this->seed([
            AcademicYearSeeder::class,
            SemesterSeeder::class,
            ScheduleConfigSeeder::class,
        ]);

        $firstSnapshot = [
            ScheduleConfig::query()
                ->with(['academicYear', 'semester'])
                ->orderBy('id')
                ->get()
                ->map(fn (ScheduleConfig $config): array => [
                    'name' => $config->name,
                    'status' => $config->status,
                    'academic_year' => $config->academicYear?->name,
                    'semester' => $config->semester?->name,
                ])
                ->all(),
            ScheduleVersion::query()
                ->with(['scheduleConfig', 'creator'])
                ->orderBy('id')
                ->get()
                ->map(fn (ScheduleVersion $version): array => [
                    'config' => $version->scheduleConfig?->name,
                    'version_number' => $version->version_number,
                    'status' => $version->status,
                    'created_by' => $version->creator?->email,
                    'notes' => $version->notes,
                ])
                ->all(),
        ];

        $this->assertCount(1, $firstSnapshot[0]);
        $this->assertSame('Jadwal Pelajaran Reguler', $firstSnapshot[0][0]['name']);
        $this->assertSame('active', $firstSnapshot[0][0]['status']);
        $this->assertCount(1, $firstSnapshot[1]);
        $this->assertSame('Jadwal Pelajaran Reguler', $firstSnapshot[1][0]['config']);
        $this->assertSame(1, $firstSnapshot[1][0]['version_number']);
        $this->assertSame('draft', $firstSnapshot[1][0]['status']);
        $this->assertSame($creator->email, $firstSnapshot[1][0]['created_by']);

        $this->seed([
            AcademicYearSeeder::class,
            SemesterSeeder::class,
            ScheduleConfigSeeder::class,
        ]);

        $secondSnapshot = [
            ScheduleConfig::query()
                ->with(['academicYear', 'semester'])
                ->orderBy('id')
                ->get()
                ->map(fn (ScheduleConfig $config): array => [
                    'name' => $config->name,
                    'status' => $config->status,
                    'academic_year' => $config->academicYear?->name,
                    'semester' => $config->semester?->name,
                ])
                ->all(),
            ScheduleVersion::query()
                ->with(['scheduleConfig', 'creator'])
                ->orderBy('id')
                ->get()
                ->map(fn (ScheduleVersion $version): array => [
                    'config' => $version->scheduleConfig?->name,
                    'version_number' => $version->version_number,
                    'status' => $version->status,
                    'created_by' => $version->creator?->email,
                    'notes' => $version->notes,
                ])
                ->all(),
        ];

        $this->assertSame($firstSnapshot, $secondSnapshot);
    }
}
