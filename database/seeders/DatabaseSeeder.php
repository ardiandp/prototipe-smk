<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'active' => true,
            ]
        );

        $this->call(RolePermissionSeeder::class);
        $this->call(SchoolProfileSeeder::class);
        $this->call(HomePageSeeder::class);
        $this->call(AcademicYearSeeder::class);
        $this->call(SemesterSeeder::class);
        $this->call(ScheduleConfigSeeder::class);
        $this->call(SchoolDaySeeder::class);
        $this->call(PeriodSlotSeeder::class);
        $this->call(DepartmentSeeder::class);
        $this->call(CompetencySeeder::class);
        $this->call(EducationLevelSeeder::class);
        $this->call(ClassroomSeeder::class);
        $this->call(SchoolClassSeeder::class);
        $this->call(SubjectSeeder::class);
        $this->call(CurriculumSeeder::class);
        $this->call(GuardianSeeder::class);
        $this->call(StudentSeeder::class);
        $this->call(ClassEnrollmentSeeder::class);
        $this->call(TeacherSeeder::class);
        $this->call(TeacherAvailabilitySeeder::class);
        $this->call(TeacherAssignmentSeeder::class);
        $this->call(ScheduleSeeder::class);
        $this->call(StudentAttendanceSeeder::class);
        $this->call(HomeroomAssignmentSeeder::class);
        $this->call(TefaUnitSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(MaterialSeeder::class);
        $this->call(WorkOrderSeeder::class);
        $this->call(TaskAssignmentSeeder::class);
        $this->call(MaterialLedgerSeeder::class);
    }
}
