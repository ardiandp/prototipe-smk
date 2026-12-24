<?php

namespace Tests\Feature;

use App\Models\PeriodSlot;
use App\Models\SchoolDay;
use App\Models\User;
use Database\Seeders\PeriodSlotSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SchoolDaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimetableConfigurationTest extends TestCase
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
    private function schoolDayPayload(array $overrides = []): array
    {
        return array_merge([
            'day_of_week' => 1,
            'name' => 'Senin',
            'sort_order' => 1,
            'is_active' => '1',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function periodSlotPayload(array $overrides = []): array
    {
        return array_merge([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '07:40',
            'slot_type' => 'lesson',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_guest_is_redirected_from_timetable_configuration_pages(): void
    {
        $schoolDay = SchoolDay::factory()->create();
        $periodSlot = PeriodSlot::factory()->create();

        $this->get(route('school-days.index'))->assertRedirect(route('login'));
        $this->get(route('school-days.create'))->assertRedirect(route('login'));
        $this->get(route('school-days.edit', $schoolDay))->assertRedirect(route('login'));
        $this->post(route('school-days.store'), $this->schoolDayPayload())->assertRedirect(route('login'));
        $this->put(route('school-days.update', $schoolDay), $this->schoolDayPayload())->assertRedirect(route('login'));
        $this->delete(route('school-days.destroy', $schoolDay))->assertRedirect(route('login'));

        $this->get(route('period-slots.index'))->assertRedirect(route('login'));
        $this->get(route('period-slots.create'))->assertRedirect(route('login'));
        $this->get(route('period-slots.edit', $periodSlot))->assertRedirect(route('login'));
        $this->post(route('period-slots.store'), $this->periodSlotPayload())->assertRedirect(route('login'));
        $this->put(route('period-slots.update', $periodSlot), $this->periodSlotPayload())->assertRedirect(route('login'));
        $this->delete(route('period-slots.destroy', $periodSlot))->assertRedirect(route('login'));

        $this->assertDatabaseCount('school_days', 1);
        $this->assertDatabaseCount('period_slots', 1);
    }

    public function test_teacher_and_homeroom_teacher_cannot_access_timetable_configuration(): void
    {
        $schoolDay = SchoolDay::factory()->create();
        $periodSlot = PeriodSlot::factory()->create();

        foreach (['teacher', 'homeroom_teacher'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)->get(route('school-days.index'))->assertForbidden();
            $this->actingAs($user)->get(route('school-days.create'))->assertForbidden();
            $this->actingAs($user)->get(route('school-days.edit', $schoolDay))->assertForbidden();
            $this->actingAs($user)
                ->post(route('school-days.store'), $this->schoolDayPayload(['day_of_week' => 2, 'name' => 'Selasa']))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('school-days.update', $schoolDay), $this->schoolDayPayload(['name' => 'Diubah']))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('school-days.destroy', $schoolDay))->assertForbidden();

            $this->actingAs($user)->get(route('period-slots.index'))->assertForbidden();
            $this->actingAs($user)->get(route('period-slots.create'))->assertForbidden();
            $this->actingAs($user)->get(route('period-slots.edit', $periodSlot))->assertForbidden();
            $this->actingAs($user)
                ->post(route('period-slots.store'), $this->periodSlotPayload(['period_number' => 2, 'start_time' => '08:00', 'end_time' => '08:40']))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('period-slots.update', $periodSlot), $this->periodSlotPayload(['name' => 'Diubah']))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('period-slots.destroy', $periodSlot))->assertForbidden();
        }

        $this->assertDatabaseCount('school_days', 1);
        $this->assertDatabaseCount('period_slots', 1);
    }

    public function test_principal_and_curriculum_can_view_but_cannot_mutate_timetable_configuration(): void
    {
        $schoolDay = SchoolDay::factory()->create(['day_of_week' => 1, 'name' => 'Senin', 'sort_order' => 1]);
        $periodSlot = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '07:40',
            'slot_type' => 'lesson',
        ]);

        foreach (['principal', 'curriculum'] as $roleName) {
            $user = $this->userWithRole($roleName);

            $this->actingAs($user)
                ->get(route('school-days.index'))
                ->assertOk()
                ->assertSee('Senin');

            $this->actingAs($user)
                ->get(route('period-slots.index'))
                ->assertOk()
                ->assertSee('Jam Ke-1')
                ->assertSee('07:00 - 07:40');

            $this->actingAs($user)->get(route('school-days.create'))->assertForbidden();
            $this->actingAs($user)->get(route('school-days.edit', $schoolDay))->assertForbidden();
            $this->actingAs($user)
                ->post(route('school-days.store'), $this->schoolDayPayload(['day_of_week' => 2, 'name' => 'Selasa']))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('school-days.update', $schoolDay), $this->schoolDayPayload(['name' => 'Diubah']))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('school-days.destroy', $schoolDay))->assertForbidden();

            $this->actingAs($user)->get(route('period-slots.create'))->assertForbidden();
            $this->actingAs($user)->get(route('period-slots.edit', $periodSlot))->assertForbidden();
            $this->actingAs($user)
                ->post(route('period-slots.store'), $this->periodSlotPayload(['period_number' => 2, 'start_time' => '08:00', 'end_time' => '08:40']))
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('period-slots.update', $periodSlot), $this->periodSlotPayload(['name' => 'Diubah']))
                ->assertForbidden();
            $this->actingAs($user)->delete(route('period-slots.destroy', $periodSlot))->assertForbidden();
        }

        $this->assertDatabaseCount('school_days', 1);
        $this->assertDatabaseCount('period_slots', 1);
    }

    public function test_admin_can_manage_school_days(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('school-days.store'), $this->schoolDayPayload([
                'day_of_week' => 6,
                'name' => 'Sabtu',
                'sort_order' => 6,
                'is_active' => '1',
            ]))
            ->assertRedirect(route('school-days.index'))
            ->assertSessionHasNoErrors();

        $schoolDay = SchoolDay::query()->firstOrFail();

        $this->assertDatabaseHas('school_days', [
            'id' => $schoolDay->id,
            'day_of_week' => 6,
            'name' => 'Sabtu',
            'sort_order' => 6,
            'is_active' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('school-days.index'))
            ->assertOk()
            ->assertSee('Sabtu')
            ->assertSee('Aktif');

        $this->actingAs($admin)
            ->get(route('school-days.edit', $schoolDay))
            ->assertOk()
            ->assertSee('Sabtu');

        $this->actingAs($admin)
            ->put(route('school-days.update', $schoolDay), $this->schoolDayPayload([
                'day_of_week' => 6,
                'name' => 'Sabtu Kegiatan',
                'sort_order' => 7,
                'is_active' => '0',
            ]))
            ->assertRedirect(route('school-days.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('school_days', [
            'id' => $schoolDay->id,
            'name' => 'Sabtu Kegiatan',
            'sort_order' => 7,
            'is_active' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('school-days.index'))
            ->assertOk()
            ->assertSee('Sabtu Kegiatan')
            ->assertSee('Nonaktif');

        $this->actingAs($admin)
            ->delete(route('school-days.destroy', $schoolDay))
            ->assertRedirect(route('school-days.index'));

        $this->assertDatabaseMissing('school_days', ['id' => $schoolDay->id]);
    }

    public function test_school_day_defaults_active_when_status_is_omitted(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('school-days.store'), [
                'day_of_week' => 2,
                'name' => 'Selasa',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('school-days.index'))
            ->assertSessionHasNoErrors();

        $schoolDay = SchoolDay::query()->firstOrFail();

        $this->assertTrue($schoolDay->is_active);
        $this->assertDatabaseHas('school_days', [
            'id' => $schoolDay->id,
            'day_of_week' => 2,
            'is_active' => 1,
        ]);
    }

    public function test_school_day_fields_and_unique_day_are_validated(): void
    {
        $admin = $this->userWithRole('admin');
        $existing = SchoolDay::factory()->create(['day_of_week' => 1, 'name' => 'Senin', 'sort_order' => 1]);
        $other = SchoolDay::factory()->create(['day_of_week' => 2, 'name' => 'Selasa', 'sort_order' => 2]);

        $this->actingAs($admin)
            ->from(route('school-days.create'))
            ->post(route('school-days.store'), $this->schoolDayPayload([
                'day_of_week' => 1,
                'name' => '',
                'sort_order' => 0,
                'is_active' => 'maybe',
            ]))
            ->assertRedirect(route('school-days.create'))
            ->assertSessionHasErrors(['day_of_week', 'name', 'sort_order', 'is_active']);

        foreach ([0, 8] as $invalidDay) {
            $this->actingAs($admin)
                ->from(route('school-days.create'))
                ->post(route('school-days.store'), $this->schoolDayPayload([
                    'day_of_week' => $invalidDay,
                    'name' => 'Hari Invalid',
                ]))
                ->assertRedirect(route('school-days.create'))
                ->assertSessionHasErrors('day_of_week');
        }

        $this->assertDatabaseCount('school_days', 2);

        $this->actingAs($admin)
            ->put(route('school-days.update', $existing), $this->schoolDayPayload([
                'day_of_week' => 1,
                'name' => 'Senin Diperbarui',
                'sort_order' => 1,
            ]))
            ->assertRedirect(route('school-days.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('school_days', [
            'id' => $existing->id,
            'name' => 'Senin Diperbarui',
        ]);

        $this->actingAs($admin)
            ->from(route('school-days.edit', $existing))
            ->put(route('school-days.update', $existing), $this->schoolDayPayload([
                'day_of_week' => $other->day_of_week,
                'name' => 'Duplikat',
            ]))
            ->assertRedirect(route('school-days.edit', $existing))
            ->assertSessionHasErrors('day_of_week');
    }

    public function test_admin_can_manage_period_slots(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('period-slots.store'), $this->periodSlotPayload([
                'period_number' => 14,
                'name' => 'Jam Ke-11',
                'start_time' => '15:10',
                'end_time' => '15:50',
                'slot_type' => 'lesson',
            ]))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasNoErrors();

        $periodSlot = PeriodSlot::query()->firstOrFail();

        $this->assertSame(14, $periodSlot->period_number);
        $this->assertSame('Jam Ke-11', $periodSlot->name);
        $this->assertSame('15:10', $periodSlot->startTimeLabel());
        $this->assertSame('15:50', $periodSlot->endTimeLabel());
        $this->assertSame('lesson', $periodSlot->slot_type);
        $this->assertTrue($periodSlot->is_active);

        $this->actingAs($admin)
            ->get(route('period-slots.index'))
            ->assertOk()
            ->assertSee('Jam Ke-11')
            ->assertSee('15:10 - 15:50')
            ->assertSee('Pelajaran')
            ->assertSee('Aktif');

        $this->actingAs($admin)
            ->get(route('period-slots.edit', $periodSlot))
            ->assertOk()
            ->assertSee('Jam Ke-11')
            ->assertSee('15:10');

        $this->actingAs($admin)
            ->put(route('period-slots.update', $periodSlot), $this->periodSlotPayload([
                'period_number' => 14,
                'name' => 'Jam Ke-11 Praktik',
                'start_time' => '15:10',
                'end_time' => '16:00',
                'slot_type' => 'other',
                'is_active' => '0',
            ]))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasNoErrors();

        $periodSlot->refresh();

        $this->assertSame('Jam Ke-11 Praktik', $periodSlot->name);
        $this->assertSame('16:00', $periodSlot->endTimeLabel());
        $this->assertSame('other', $periodSlot->slot_type);
        $this->assertFalse($periodSlot->is_active);

        $this->actingAs($admin)
            ->get(route('period-slots.index'))
            ->assertOk()
            ->assertSee('Jam Ke-11 Praktik')
            ->assertSee('Nonaktif');

        $this->actingAs($admin)
            ->delete(route('period-slots.destroy', $periodSlot))
            ->assertRedirect(route('period-slots.index'));

        $this->assertDatabaseMissing('period_slots', ['id' => $periodSlot->id]);
    }

    public function test_invalid_period_slot_time_ranges_are_rejected(): void
    {
        $admin = $this->userWithRole('admin');
        $invalidRanges = [
            ['start_time' => '10:00', 'end_time' => '09:00'],
            ['start_time' => '10:00', 'end_time' => '10:00'],
            ['start_time' => '25:00', 'end_time' => '26:00'],
            ['start_time' => '', 'end_time' => ''],
        ];

        foreach ($invalidRanges as $index => $range) {
            $this->actingAs($admin)
                ->from(route('period-slots.create'))
                ->post(route('period-slots.store'), $this->periodSlotPayload([
                    'period_number' => $index + 1,
                ] + $range))
                ->assertRedirect(route('period-slots.create'))
                ->assertSessionHasErrors();
        }

        $this->assertDatabaseCount('period_slots', 0);

        $slot = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]);

        $this->actingAs($admin)
            ->from(route('period-slots.edit', $slot))
            ->put(route('period-slots.update', $slot), $this->periodSlotPayload([
                'period_number' => 1,
                'name' => 'Jam Terbalik',
                'start_time' => '08:00',
                'end_time' => '07:00',
            ]))
            ->assertRedirect(route('period-slots.edit', $slot))
            ->assertSessionHasErrors('end_time');

        $this->assertDatabaseHas('period_slots', [
            'id' => $slot->id,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]);
    }

    public function test_overlapping_period_slots_are_rejected_and_adjacent_slots_allowed(): void
    {
        $admin = $this->userWithRole('admin');

        PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Pertama',
            'start_time' => '07:00',
            'end_time' => '08:00',
            'slot_type' => 'lesson',
        ]);

        $overlappingRanges = [
            ['start_time' => '07:30', 'end_time' => '08:30'],
            ['start_time' => '06:30', 'end_time' => '07:30'],
            ['start_time' => '07:10', 'end_time' => '07:50'],
            ['start_time' => '06:00', 'end_time' => '09:00'],
            ['start_time' => '07:00', 'end_time' => '08:00'],
        ];

        foreach ($overlappingRanges as $index => $range) {
            $this->actingAs($admin)
                ->from(route('period-slots.create'))
                ->post(route('period-slots.store'), $this->periodSlotPayload([
                    'period_number' => $index + 2,
                    'name' => 'Slot Bertumpang Tindih',
                ] + $range))
                ->assertRedirect(route('period-slots.create'))
                ->assertSessionHasErrors('start_time');
        }

        $this->assertDatabaseCount('period_slots', 1);

        $this->actingAs($admin)
            ->post(route('period-slots.store'), $this->periodSlotPayload([
                'period_number' => 2,
                'name' => 'Istirahat Sebelum',
                'start_time' => '06:00',
                'end_time' => '07:00',
                'slot_type' => 'break',
            ]))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('period-slots.store'), $this->periodSlotPayload([
                'period_number' => 3,
                'name' => 'Jam Kedua',
                'start_time' => '08:00',
                'end_time' => '08:40',
            ]))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('period_slots', 3);

        PeriodSlot::factory()->inactive()->create([
            'period_number' => 4,
            'name' => 'Slot Nonaktif',
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        $this->actingAs($admin)
            ->from(route('period-slots.create'))
            ->post(route('period-slots.store'), $this->periodSlotPayload([
                'period_number' => 5,
                'name' => 'Menimpa Slot Nonaktif',
                'start_time' => '09:30',
                'end_time' => '10:30',
            ]))
            ->assertRedirect(route('period-slots.create'))
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('period_slots', 4);
    }

    public function test_updating_slot_ignores_itself_but_rejects_overlap_with_other_slots(): void
    {
        $admin = $this->userWithRole('admin');
        $first = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Pertama',
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]);
        $second = PeriodSlot::factory()->create([
            'period_number' => 2,
            'name' => 'Jam Kedua',
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        $this->actingAs($admin)
            ->put(route('period-slots.update', $first), $this->periodSlotPayload([
                'period_number' => 1,
                'name' => 'Jam Pertama Diperpanjang',
                'start_time' => '07:15',
                'end_time' => '08:30',
            ]))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('period_slots', [
            'id' => $first->id,
            'name' => 'Jam Pertama Diperpanjang',
            'start_time' => '07:15',
            'end_time' => '08:30',
        ]);

        $this->actingAs($admin)
            ->from(route('period-slots.edit', $first))
            ->put(route('period-slots.update', $first), $this->periodSlotPayload([
                'period_number' => 1,
                'name' => 'Jam Pertama Menimpa',
                'start_time' => '08:30',
                'end_time' => '09:30',
            ]))
            ->assertRedirect(route('period-slots.edit', $first))
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseHas('period_slots', [
            'id' => $first->id,
            'name' => 'Jam Pertama Diperpanjang',
            'start_time' => '07:15',
            'end_time' => '08:30',
        ]);
        $this->assertDatabaseHas('period_slots', [
            'id' => $second->id,
            'name' => 'Jam Kedua',
        ]);
    }

    public function test_period_slot_fields_and_unique_number_are_validated(): void
    {
        $admin = $this->userWithRole('admin');
        $existing = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '07:40',
        ]);
        $other = PeriodSlot::factory()->create([
            'period_number' => 2,
            'name' => 'Jam Ke-2',
            'start_time' => '08:00',
            'end_time' => '08:40',
        ]);

        $this->actingAs($admin)
            ->from(route('period-slots.create'))
            ->post(route('period-slots.store'), $this->periodSlotPayload([
                'period_number' => 1,
                'name' => '',
                'start_time' => '09:00',
                'end_time' => '09:40',
                'slot_type' => 'unknown',
                'is_active' => 'maybe',
            ]))
            ->assertRedirect(route('period-slots.create'))
            ->assertSessionHasErrors(['period_number', 'name', 'slot_type', 'is_active']);

        $this->actingAs($admin)
            ->from(route('period-slots.create'))
            ->post(route('period-slots.store'), $this->periodSlotPayload([
                'period_number' => 0,
            ]))
            ->assertRedirect(route('period-slots.create'))
            ->assertSessionHasErrors('period_number');

        $this->assertDatabaseCount('period_slots', 2);

        $this->actingAs($admin)
            ->put(route('period-slots.update', $existing), $this->periodSlotPayload([
                'period_number' => 1,
                'name' => 'Jam Ke-1 Diperbarui',
                'start_time' => '07:00',
                'end_time' => '07:40',
            ]))
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('period_slots', [
            'id' => $existing->id,
            'name' => 'Jam Ke-1 Diperbarui',
        ]);

        $this->actingAs($admin)
            ->from(route('period-slots.edit', $existing))
            ->put(route('period-slots.update', $existing), $this->periodSlotPayload([
                'period_number' => $other->period_number,
                'name' => 'Nomor Duplikat',
                'start_time' => '07:00',
                'end_time' => '07:40',
            ]))
            ->assertRedirect(route('period-slots.edit', $existing))
            ->assertSessionHasErrors('period_number');
    }

    public function test_period_slot_defaults_active_when_status_is_omitted(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('period-slots.store'), [
                'period_number' => 1,
                'name' => 'Jam Ke-1',
                'start_time' => '07:00',
                'end_time' => '07:40',
                'slot_type' => 'lesson',
            ])
            ->assertRedirect(route('period-slots.index'))
            ->assertSessionHasNoErrors();

        $this->assertTrue(PeriodSlot::query()->firstOrFail()->is_active);
    }

    public function test_school_day_index_supports_search_and_filters(): void
    {
        $admin = $this->userWithRole('admin');
        $monday = SchoolDay::factory()->create(['day_of_week' => 1, 'name' => 'Senin', 'sort_order' => 1, 'is_active' => true]);
        $saturday = SchoolDay::factory()->inactive()->create(['day_of_week' => 6, 'name' => 'Sabtu', 'sort_order' => 6]);

        $this->actingAs($admin)
            ->get(route('school-days.index', ['q' => 'Sabtu']))
            ->assertOk()
            ->assertSee('Sabtu')
            ->assertDontSee('fw-semibold">Senin')
            ->assertViewHas('schoolDays', fn ($days) => $days->count() === 1 && $days->first()->is($saturday));

        $this->actingAs($admin)
            ->get(route('school-days.index', ['status' => '0']))
            ->assertOk()
            ->assertSee('Sabtu')
            ->assertDontSee('fw-semibold">Senin')
            ->assertViewHas('schoolDays', fn ($days) => $days->count() === 1 && $days->first()->is($saturday));

        $this->actingAs($admin)
            ->get(route('school-days.index', ['status' => '1']))
            ->assertOk()
            ->assertSee('Senin')
            ->assertDontSee('Sabtu')
            ->assertViewHas('schoolDays', fn ($days) => $days->count() === 1 && $days->first()->is($monday));
    }

    public function test_period_slot_index_supports_search_and_filters(): void
    {
        $admin = $this->userWithRole('admin');
        $lesson = PeriodSlot::factory()->create([
            'period_number' => 1,
            'name' => 'Jam Ke-1',
            'start_time' => '07:00',
            'end_time' => '07:40',
            'slot_type' => 'lesson',
            'is_active' => true,
        ]);
        $break = PeriodSlot::factory()->breakSlot()->inactive()->create([
            'period_number' => 2,
            'name' => 'Istirahat 1',
            'start_time' => '07:40',
            'end_time' => '08:00',
        ]);

        $this->actingAs($admin)
            ->get(route('period-slots.index', ['q' => 'Istirahat']))
            ->assertOk()
            ->assertSee('Istirahat 1')
            ->assertDontSee('fw-semibold">Jam Ke-1')
            ->assertViewHas('periodSlots', fn ($slots) => $slots->count() === 1 && $slots->first()->is($break));

        $this->actingAs($admin)
            ->get(route('period-slots.index', ['slot_type' => 'break']))
            ->assertOk()
            ->assertSee('Istirahat 1')
            ->assertDontSee('fw-semibold">Jam Ke-1')
            ->assertViewHas('periodSlots', fn ($slots) => $slots->count() === 1 && $slots->first()->is($break));

        $this->actingAs($admin)
            ->get(route('period-slots.index', ['status' => '0']))
            ->assertOk()
            ->assertSee('Istirahat 1')
            ->assertDontSee('fw-semibold">Jam Ke-1')
            ->assertViewHas('periodSlots', fn ($slots) => $slots->count() === 1 && $slots->first()->is($break));

        $this->actingAs($admin)
            ->get(route('period-slots.index', ['status' => '1']))
            ->assertOk()
            ->assertSee('Jam Ke-1')
            ->assertDontSee('Istirahat 1')
            ->assertViewHas('periodSlots', fn ($slots) => $slots->count() === 1 && $slots->first()->is($lesson));
    }

    public function test_school_day_and_period_slot_seeders_create_valid_deterministic_dummy_data(): void
    {
        $this->seed(SchoolDaySeeder::class);
        $this->seed(PeriodSlotSeeder::class);
        $this->seed(SchoolDaySeeder::class);
        $this->seed(PeriodSlotSeeder::class);

        $schoolDays = SchoolDay::query()->orderBy('sort_order')->get();

        $this->assertCount(5, $schoolDays);
        $this->assertSame([1, 2, 3, 4, 5], $schoolDays->pluck('day_of_week')->all());
        $this->assertSame([1, 2, 3, 4, 5], $schoolDays->pluck('sort_order')->all());
        $this->assertSame(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'], $schoolDays->pluck('name')->all());
        $this->assertTrue($schoolDays->every(fn (SchoolDay $day): bool => $day->is_active));

        $periodSlots = PeriodSlot::query()->orderBy('period_number')->get();

        $this->assertGreaterThanOrEqual(8, $periodSlots->where('slot_type', 'lesson')->count());
        $this->assertLessThanOrEqual(10, $periodSlots->where('slot_type', 'lesson')->count());
        $this->assertGreaterThanOrEqual(1, $periodSlots->where('slot_type', 'break')->count());
        $this->assertTrue($periodSlots->every(fn (PeriodSlot $slot): bool => $slot->is_active));
        $this->assertSame(
            range(1, $periodSlots->count()),
            $periodSlots->pluck('period_number')->all()
        );

        $intervals = $periodSlots->map(fn (PeriodSlot $slot): array => [
            $this->timeToMinutes((string) $slot->start_time),
            $this->timeToMinutes((string) $slot->end_time),
        ])->all();

        foreach ($intervals as $index => [$start, $end]) {
            $this->assertLessThan($end, $start, 'Jam selesai harus lebih besar dari jam mulai.');

            if ($index === 0) {
                continue;
            }

            $previousEnd = $intervals[$index - 1][1];
            $this->assertGreaterThanOrEqual($previousEnd, $start, 'Slot seeder tidak boleh bertumpang tindih.');
        }
    }

    private function timeToMinutes(string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', substr($time, 0, 5)));

        return ($hours * 60) + $minutes;
    }
}
