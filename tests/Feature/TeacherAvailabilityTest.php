<?php

namespace Tests\Feature;

use App\Models\PeriodSlot;
use App\Models\Teacher;
use App\Models\TeacherAvailability;
use App\Models\User;
use App\Services\ScheduleValidator;
use Database\Seeders\PeriodSlotSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\TeacherAvailabilitySeeder;
use Database\Seeders\TeacherSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TeacherAvailabilityTest extends TestCase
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
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function availabilityPayload(array $overrides = []): array
    {
        return array_merge([
            'teacher_id' => null,
            'day_of_week' => 1,
            'period_slot_id' => null,
            'is_available' => '0',
            'reason' => 'Rapat dinas',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_teacher_availability_pages(): void
    {
        $availability = TeacherAvailability::factory()->create();

        $this->get(route('teacher-availabilities.index'))->assertRedirect(route('login'));
        $this->get(route('teacher-availabilities.create'))->assertRedirect(route('login'));
        $this->get(route('teacher-availabilities.edit', $availability))->assertRedirect(route('login'));
        $this->post(route('teacher-availabilities.store'), $this->availabilityPayload([
            'teacher_id' => $availability->teacher_id,
            'period_slot_id' => $availability->period_slot_id,
        ]))->assertRedirect(route('login'));
        $this->put(route('teacher-availabilities.update', $availability), $this->availabilityPayload([
            'teacher_id' => $availability->teacher_id,
            'period_slot_id' => $availability->period_slot_id,
        ]))->assertRedirect(route('login'));
        $this->delete(route('teacher-availabilities.destroy', $availability))->assertRedirect(route('login'));

        $this->assertDatabaseCount('teacher_availabilities', 1);
    }

    public function test_teacher_and_homeroom_teacher_cannot_access_teacher_availability_management(): void
    {
        $availability = TeacherAvailability::factory()->create();
        $otherTeacher = Teacher::factory()->create();
        $otherSlot = PeriodSlot::factory()->create([
            'period_number' => 2,
            'start_time' => '08:00',
            'end_time' => '08:40',
        ]);

        foreach (['teacher', 'homeroom_teacher'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('teacher-availabilities.index'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-availabilities.create'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-availabilities.edit', $availability))->assertForbidden();
            $this->actingAs($user)
                ->post(route('teacher-availabilities.store'), $this->availabilityPayload([
                    'teacher_id' => $otherTeacher->id,
                    'period_slot_id' => $otherSlot->id,
                ]))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('teacher-availabilities.update', $availability), $this->availabilityPayload([
                    'teacher_id' => $availability->teacher_id,
                    'period_slot_id' => $availability->period_slot_id,
                    'reason' => 'Diubah',
                ]))
                ->assertForbidden();
            $this->actingAs($user)
                ->delete(route('teacher-availabilities.destroy', $availability))
                ->assertForbidden();
        }

        $this->assertDatabaseHas('teacher_availabilities', [
            'id' => $availability->id,
            'reason' => $availability->reason,
        ]);
        $this->assertDatabaseCount('teacher_availabilities', 1);
    }

    public function test_principal_and_curriculum_can_view_but_cannot_mutate_teacher_availabilities(): void
    {
        $teacher = Teacher::factory()->create([
            'full_name' => 'Ibu Rina Ketersediaan',
            'employee_number' => 'PEG-9001',
        ]);
        $slot = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '07:40',
            'slot_type' => 'lesson',
        ]);
        $availability = TeacherAvailability::factory()->unavailable('Rapat dinas')->create([
            'teacher_id' => $teacher->id,
            'day_of_week' => 1,
            'period_slot_id' => $slot->id,
        ]);
        $otherTeacher = Teacher::factory()->create();
        $otherSlot = PeriodSlot::factory()->create([
            'period_number' => 2,
            'start_time' => '08:00',
            'end_time' => '08:40',
        ]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('teacher-availabilities.index'))
                ->assertOk()
                ->assertSee('Ibu Rina Ketersediaan')
                ->assertSee('PEG-9001')
                ->assertSee('Senin')
                ->assertSee('Jam Ke-1')
                ->assertSee('Tidak Tersedia')
                ->assertSee('Rapat dinas');

            $this->actingAs($user)->get(route('teacher-availabilities.create'))->assertForbidden();
            $this->actingAs($user)->get(route('teacher-availabilities.edit', $availability))->assertForbidden();
            $this->actingAs($user)
                ->post(route('teacher-availabilities.store'), $this->availabilityPayload([
                    'teacher_id' => $otherTeacher->id,
                    'period_slot_id' => $otherSlot->id,
                ]))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('teacher-availabilities.update', $availability), $this->availabilityPayload([
                    'teacher_id' => $teacher->id,
                    'period_slot_id' => $slot->id,
                    'is_available' => '1',
                    'reason' => 'Diubah',
                ]))
                ->assertForbidden();
            $this->actingAs($user)
                ->delete(route('teacher-availabilities.destroy', $availability))
                ->assertForbidden();
        }

        $this->assertDatabaseHas('teacher_availabilities', [
            'id' => $availability->id,
            'is_available' => 0,
            'reason' => 'Rapat dinas',
        ]);
        $this->assertDatabaseCount('teacher_availabilities', 1);
    }

    public function test_admin_can_manage_teacher_availabilities(): void
    {
        $admin = $this->userWithRole('admin');
        $teacher = Teacher::factory()->create([
            'full_name' => 'Budi Pengajar',
            'employee_number' => 'PEG-0001',
        ]);
        $slot = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '07:40',
            'slot_type' => 'lesson',
        ]);

        $this->actingAs($admin)
            ->post(route('teacher-availabilities.store'), $this->availabilityPayload([
                'teacher_id' => $teacher->id,
                'day_of_week' => 1,
                'period_slot_id' => $slot->id,
                'is_available' => '0',
                'reason' => 'Rapat dinas',
            ]))
            ->assertRedirect(route('teacher-availabilities.index'))
            ->assertSessionHasNoErrors();

        $availability = TeacherAvailability::query()->firstOrFail();

        $this->assertDatabaseHas('teacher_availabilities', [
            'id' => $availability->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => 1,
            'period_slot_id' => $slot->id,
            'is_available' => 0,
            'reason' => 'Rapat dinas',
        ]);

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index'))
            ->assertOk()
            ->assertSee('Budi Pengajar')
            ->assertSee('Senin')
            ->assertSee('Jam Ke-1')
            ->assertSee('07:00 - 07:40')
            ->assertSee('Tidak Tersedia')
            ->assertSee('Rapat dinas');

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.edit', $availability))
            ->assertOk()
            ->assertSee('Budi Pengajar')
            ->assertSee('Rapat dinas');

        $this->actingAs($admin)
            ->put(route('teacher-availabilities.update', $availability), $this->availabilityPayload([
                'teacher_id' => $teacher->id,
                'day_of_week' => 1,
                'period_slot_id' => $slot->id,
                'is_available' => '1',
                'reason' => '',
            ]))
            ->assertRedirect(route('teacher-availabilities.index'))
            ->assertSessionHasNoErrors();

        $availability->refresh();

        $this->assertTrue($availability->is_available);
        $this->assertNull($availability->reason);
        $this->assertSame('Senin', $availability->dayName());

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index'))
            ->assertOk()
            ->assertSee('Tersedia')
            ->assertDontSee('badge text-bg-danger', false);

        $this->actingAs($admin)
            ->delete(route('teacher-availabilities.destroy', $availability))
            ->assertRedirect(route('teacher-availabilities.index'));

        $this->assertDatabaseMissing('teacher_availabilities', ['id' => $availability->id]);
    }

    public function test_availability_defaults_to_available_when_status_is_omitted(): void
    {
        $admin = $this->userWithRole('admin');
        $teacher = Teacher::factory()->create();
        $slot = PeriodSlot::factory()->create();

        $this->actingAs($admin)
            ->post(route('teacher-availabilities.store'), [
                'teacher_id' => $teacher->id,
                'day_of_week' => 2,
                'period_slot_id' => $slot->id,
                'reason' => '   ',
            ])
            ->assertRedirect(route('teacher-availabilities.index'))
            ->assertSessionHasNoErrors();

        $availability = TeacherAvailability::query()->firstOrFail();

        $this->assertTrue($availability->is_available);
        $this->assertNull($availability->reason);
    }

    public function test_availability_fields_and_unique_combination_are_validated(): void
    {
        $admin = $this->userWithRole('admin');
        $teacher = Teacher::factory()->create();
        $slot = PeriodSlot::factory()->create([
            'period_number' => 1,
            'start_time' => '07:00',
            'end_time' => '07:40',
        ]);
        $otherSlot = PeriodSlot::factory()->create([
            'period_number' => 2,
            'start_time' => '08:00',
            'end_time' => '08:40',
        ]);
        $existing = TeacherAvailability::factory()->unavailable('Rapat dinas')->create([
            'teacher_id' => $teacher->id,
            'day_of_week' => 1,
            'period_slot_id' => $slot->id,
        ]);
        $otherAvailability = TeacherAvailability::factory()->available()->create([
            'teacher_id' => $teacher->id,
            'day_of_week' => 1,
            'period_slot_id' => $otherSlot->id,
        ]);

        $this->actingAs($admin)
            ->from(route('teacher-availabilities.create'))
            ->post(route('teacher-availabilities.store'), [
                'teacher_id' => null,
                'day_of_week' => 8,
                'period_slot_id' => 99999,
                'is_available' => 'maybe',
                'reason' => str_repeat('a', 256),
            ])
            ->assertRedirect(route('teacher-availabilities.create'))
            ->assertSessionHasErrors(['teacher_id', 'day_of_week', 'period_slot_id', 'is_available', 'reason']);

        foreach ([0, 8] as $invalidDay) {
            $this->actingAs($admin)
                ->from(route('teacher-availabilities.create'))
                ->post(route('teacher-availabilities.store'), [
                    'teacher_id' => $teacher->id,
                    'day_of_week' => $invalidDay,
                    'period_slot_id' => $otherSlot->id,
                    'is_available' => '1',
                ])
                ->assertRedirect(route('teacher-availabilities.create'))
                ->assertSessionHasErrors('day_of_week');
        }

        $this->actingAs($admin)
            ->from(route('teacher-availabilities.create'))
            ->post(route('teacher-availabilities.store'), $this->availabilityPayload([
                'teacher_id' => $teacher->id,
                'day_of_week' => 1,
                'period_slot_id' => $slot->id,
            ]))
            ->assertRedirect(route('teacher-availabilities.create'))
            ->assertSessionHasErrors('period_slot_id');

        $this->assertDatabaseCount('teacher_availabilities', 2);

        $this->actingAs($admin)
            ->put(route('teacher-availabilities.update', $existing), $this->availabilityPayload([
                'teacher_id' => $teacher->id,
                'day_of_week' => 1,
                'period_slot_id' => $slot->id,
                'is_available' => '0',
                'reason' => 'Rapat dinas diperbarui',
            ]))
            ->assertRedirect(route('teacher-availabilities.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('teacher_availabilities', [
            'id' => $existing->id,
            'reason' => 'Rapat dinas diperbarui',
        ]);

        $this->actingAs($admin)
            ->from(route('teacher-availabilities.edit', $otherAvailability))
            ->put(route('teacher-availabilities.update', $otherAvailability), $this->availabilityPayload([
                'teacher_id' => $teacher->id,
                'day_of_week' => 1,
                'period_slot_id' => $slot->id,
            ]))
            ->assertRedirect(route('teacher-availabilities.edit', $otherAvailability))
            ->assertSessionHasErrors('period_slot_id');

        $this->assertDatabaseHas('teacher_availabilities', [
            'id' => $otherAvailability->id,
            'period_slot_id' => $otherSlot->id,
            'is_available' => 1,
        ]);
    }

    public function test_deleted_teacher_cannot_be_used_for_new_availability(): void
    {
        $admin = $this->userWithRole('admin');
        $teacher = Teacher::factory()->create();
        $slot = PeriodSlot::factory()->create();
        $teacher->delete();

        $this->actingAs($admin)
            ->from(route('teacher-availabilities.create'))
            ->post(route('teacher-availabilities.store'), $this->availabilityPayload([
                'teacher_id' => $teacher->id,
                'period_slot_id' => $slot->id,
            ]))
            ->assertRedirect(route('teacher-availabilities.create'))
            ->assertSessionHasErrors('teacher_id');

        $this->assertDatabaseCount('teacher_availabilities', 0);
    }

    public function test_teacher_availability_index_supports_search_and_filters(): void
    {
        $admin = $this->userWithRole('admin');
        $budi = Teacher::factory()->create(['full_name' => 'Budi Pengajar', 'employee_number' => 'PEG-1001']);
        $siti = Teacher::factory()->create(['full_name' => 'Siti Pengajar', 'employee_number' => 'PEG-1002']);
        $slotOne = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '07:40',
        ]);
        $slotTwo = PeriodSlot::factory()->create([
            'period_number' => 2,
            'name' => 'Jam Ke-2',
            'start_time' => '08:00',
            'end_time' => '08:40',
        ]);
        $budiUnavailable = TeacherAvailability::factory()->unavailable('Rapat dinas')->create([
            'teacher_id' => $budi->id,
            'day_of_week' => 1,
            'period_slot_id' => $slotOne->id,
        ]);
        $sitiAvailable = TeacherAvailability::factory()->available()->create([
            'teacher_id' => $siti->id,
            'day_of_week' => 5,
            'period_slot_id' => $slotTwo->id,
        ]);

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee('fw-semibold">Budi Pengajar', false)
            ->assertDontSee('fw-semibold">Siti Pengajar', false)
            ->assertViewHas('teacherAvailabilities', fn ($items) => $items->count() === 1 && $items->first()->is($budiUnavailable));

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index', ['q' => 'Rapat dinas']))
            ->assertOk()
            ->assertSee('fw-semibold">Budi Pengajar', false)
            ->assertDontSee('fw-semibold">Siti Pengajar', false)
            ->assertViewHas('teacherAvailabilities', fn ($items) => $items->count() === 1 && $items->first()->is($budiUnavailable));

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index', ['teacher_id' => $siti->id]))
            ->assertOk()
            ->assertSee('fw-semibold">Siti Pengajar', false)
            ->assertDontSee('fw-semibold">Budi Pengajar', false)
            ->assertViewHas('teacherAvailabilities', fn ($items) => $items->count() === 1 && $items->first()->is($sitiAvailable));

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index', ['day_of_week' => 5]))
            ->assertOk()
            ->assertSee('fw-semibold">Siti Pengajar', false)
            ->assertDontSee('fw-semibold">Budi Pengajar', false)
            ->assertViewHas('teacherAvailabilities', fn ($items) => $items->count() === 1 && $items->first()->is($sitiAvailable));

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index', ['period_slot_id' => $slotOne->id]))
            ->assertOk()
            ->assertSee('fw-semibold">Budi Pengajar', false)
            ->assertDontSee('fw-semibold">Siti Pengajar', false)
            ->assertViewHas('teacherAvailabilities', fn ($items) => $items->count() === 1 && $items->first()->is($budiUnavailable));

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index', ['availability' => '0']))
            ->assertOk()
            ->assertSee('fw-semibold">Budi Pengajar', false)
            ->assertDontSee('fw-semibold">Siti Pengajar', false)
            ->assertViewHas('teacherAvailabilities', fn ($items) => $items->count() === 1 && $items->first()->is($budiUnavailable));

        $this->actingAs($admin)
            ->get(route('teacher-availabilities.index', ['availability' => '1']))
            ->assertOk()
            ->assertSee('fw-semibold">Siti Pengajar', false)
            ->assertDontSee('fw-semibold">Budi Pengajar', false)
            ->assertViewHas('teacherAvailabilities', fn ($items) => $items->count() === 1 && $items->first()->is($sitiAvailable));
    }

    public function test_schedule_validator_respects_unavailable_teacher_slots(): void
    {
        $teacher = Teacher::factory()->create();
        $otherTeacher = Teacher::factory()->create();
        $slot = PeriodSlot::factory()->create();
        $otherSlot = PeriodSlot::factory()->create([
            'period_number' => 2,
            'start_time' => '08:00',
            'end_time' => '08:40',
        ]);
        $availability = TeacherAvailability::factory()->unavailable('Rapat dinas')->create([
            'teacher_id' => $teacher->id,
            'day_of_week' => 1,
            'period_slot_id' => $slot->id,
        ]);
        $validator = app(ScheduleValidator::class);

        $this->assertFalse($validator->isTeacherAvailable($teacher->id, 1, $slot->id));
        $this->assertTrue($validator->isTeacherUnavailable($teacher->id, 1, $slot->id));
        $this->assertTrue($validator->isTeacherAvailable($teacher->id, 2, $slot->id));
        $this->assertTrue($validator->isTeacherAvailable($teacher->id, 1, $otherSlot->id));
        $this->assertTrue($validator->isTeacherAvailable($otherTeacher->id, 1, $slot->id));
        $this->assertSame([], $validator->validateTeacherAvailability($teacher->id, 2, $slot->id));
        $this->assertSame([], $validator->validateTeacherAvailability($otherTeacher->id, 1, $slot->id));

        $errors = $validator->validateTeacherAvailability($teacher->id, 1, $slot->id);

        $this->assertArrayHasKey('teacher_id', $errors);
        $this->assertStringContainsString('Guru tidak tersedia', $errors['teacher_id']);
        $this->assertStringContainsString('Rapat dinas', $errors['teacher_id']);

        try {
            $validator->assertTeacherAvailable($teacher->id, 1, $slot->id);
            $this->fail('Validator harus menolak guru yang tidak tersedia pada slot tersebut.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('teacher_id', $exception->errors());
        }

        $validator->assertTeacherAvailable($teacher->id, 2, $slot->id);
        $validator->assertTeacherAvailable($otherTeacher->id, 1, $slot->id);

        $availability->update([
            'is_available' => true,
            'reason' => null,
        ]);

        $this->assertTrue($validator->isTeacherAvailable($teacher->id, 1, $slot->id));
        $this->assertSame([], $validator->validateTeacherAvailability($teacher->id, 1, $slot->id));
    }

    public function test_period_slot_referenced_by_teacher_availability_cannot_be_deleted(): void
    {
        $admin = $this->userWithRole('admin');
        $availability = TeacherAvailability::factory()->unavailable()->create();
        $slot = $availability->periodSlot;

        $this->actingAs($admin)
            ->from(route('period-slots.index'))
            ->delete(route('period-slots.destroy', $slot))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasErrors('period_slot');

        $this->assertDatabaseHas('period_slots', ['id' => $slot->id]);
        $this->assertDatabaseHas('teacher_availabilities', ['id' => $availability->id]);
    }

    public function test_teacher_availability_seeder_creates_deterministic_dummy_data(): void
    {
        $this->seed(PeriodSlotSeeder::class);
        $this->seed(TeacherSeeder::class);
        $this->seed(TeacherAvailabilitySeeder::class);

        $firstRun = TeacherAvailability::query()
            ->with(['teacher', 'periodSlot'])
            ->orderBy('id')
            ->get()
            ->map(fn (TeacherAvailability $availability): array => [
                'teacher' => $availability->teacher->employee_number,
                'day_of_week' => $availability->day_of_week,
                'period_number' => $availability->periodSlot->period_number,
                'is_available' => $availability->is_available,
                'reason' => $availability->reason,
            ])
            ->all();

        $this->assertCount(2, $firstRun);
        $this->assertTrue(TeacherAvailability::query()->unavailable()->exists());
        $this->assertTrue(TeacherAvailability::query()->whereNotNull('reason')->exists());

        $this->seed(PeriodSlotSeeder::class);
        $this->seed(TeacherSeeder::class);
        $this->seed(TeacherAvailabilitySeeder::class);

        $secondRun = TeacherAvailability::query()
            ->with(['teacher', 'periodSlot'])
            ->orderBy('id')
            ->get()
            ->map(fn (TeacherAvailability $availability): array => [
                'teacher' => $availability->teacher->employee_number,
                'day_of_week' => $availability->day_of_week,
                'period_number' => $availability->periodSlot->period_number,
                'is_available' => $availability->is_available,
                'reason' => $availability->reason,
            ])
            ->all();

        $this->assertSame($firstRun, $secondRun);
        $this->assertSame('PEG-0001', $firstRun[0]['teacher']);
        $this->assertSame(1, $firstRun[0]['day_of_week']);
        $this->assertSame(2, $firstRun[0]['period_number']);
        $this->assertFalse($firstRun[0]['is_available']);
        $this->assertSame('PEG-0002', $firstRun[1]['teacher']);
        $this->assertSame(5, $firstRun[1]['day_of_week']);
        $this->assertFalse($firstRun[1]['is_available']);
    }
}
