<?php

namespace Database\Seeders;

use App\Models\ClassHomeroomAssignment;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\TeacherAvailability;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Seed deterministic fictional teachers.
     */
    public function run(): void
    {
        TeacherAvailability::query()->delete();
        TeacherAssignment::query()->delete();
        ClassHomeroomAssignment::query()->delete();

        Teacher::query()->withTrashed()->forceDelete();

        $teachers = Teacher::factory()
            ->count(18)
            ->sequence(fn ($sequence) => [
                'employee_number' => sprintf('PEG-%04d', $sequence->index + 1),
                'nuptk' => sprintf('%016d', 1000000000000000 + $sequence->index),
                'full_name' => 'Guru Demo '.($sequence->index + 1),
                'email' => 'guru'.($sequence->index + 1).'@example.test',
                'status' => in_array($sequence->index + 1, [17, 18], true) ? 'inactive' : 'active',
            ])
            ->create();

        $this->seedDemoAccounts($teachers);
    }

    /**
     * Seed local-only teacher login accounts linked to deterministic demo teachers.
     *
     * @param  Collection<int, Teacher>  $teachers
     */
    private function seedDemoAccounts(Collection $teachers): void
    {
        $accounts = [
            'PEG-0001' => ['email' => 'guru.a@example.test', 'name' => 'Guru Demo 1', 'role' => 'teacher'],
            'PEG-0002' => ['email' => 'guru.b@example.test', 'name' => 'Guru Demo 2', 'role' => 'teacher'],
            'PEG-0003' => ['email' => 'wali.kelas@example.test', 'name' => 'Guru Demo 3', 'role' => 'homeroom_teacher'],
        ];

        foreach ($accounts as $employeeNumber => $account) {
            $teacher = $teachers->firstWhere('employee_number', $employeeNumber);

            if (! $teacher) {
                continue;
            }

            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'active' => true,
                ]
            );

            $user->assignRole($account['role']);

            $teacher->update(['user_id' => $user->id]);
        }
    }
}
