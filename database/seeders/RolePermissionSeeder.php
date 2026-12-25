<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = [
            'view.users' => 'users',
            'create.users' => 'users',
            'update.users' => 'users',
            'delete.users' => 'users',
            'view.roles' => 'roles',
            'create.roles' => 'roles',
            'update.roles' => 'roles',
            'delete.roles' => 'roles',
            'view.permissions' => 'permissions',
            'create.permissions' => 'permissions',
            'update.permissions' => 'permissions',
            'delete.permissions' => 'permissions',
            'view.school-profile' => 'school-profiles',
            'update.school-profile' => 'school-profiles',
            'view.home-page' => 'home-page',
            'create.home-page' => 'home-page',
            'update.home-page' => 'home-page',
            'delete.home-page' => 'home-page',
            'view.academic-years' => 'academic-years',
            'create.academic-years' => 'academic-years',
            'update.academic-years' => 'academic-years',
            'delete.academic-years' => 'academic-years',
            'view.semesters' => 'semesters',
            'create.semesters' => 'semesters',
            'update.semesters' => 'semesters',
            'delete.semesters' => 'semesters',
            'manage-closed-periods' => 'academic-periods',
            'view.students' => 'students',
            'create.students' => 'students',
            'update.students' => 'students',
            'delete.students' => 'students',
            'view.guardians' => 'guardians',
            'create.guardians' => 'guardians',
            'update.guardians' => 'guardians',
            'delete.guardians' => 'guardians',
            'view.teachers' => 'teachers',
            'create.teachers' => 'teachers',
            'update.teachers' => 'teachers',
            'delete.teachers' => 'teachers',
            'view.departments' => 'departments',
            'create.departments' => 'departments',
            'update.departments' => 'departments',
            'delete.departments' => 'departments',
            'view.competencies' => 'competencies',
            'create.competencies' => 'competencies',
            'update.competencies' => 'competencies',
            'delete.competencies' => 'competencies',
            'view.education-levels' => 'education-levels',
            'create.education-levels' => 'education-levels',
            'update.education-levels' => 'education-levels',
            'delete.education-levels' => 'education-levels',
            'view.classes' => 'classes',
            'create.classes' => 'classes',
            'update.classes' => 'classes',
            'delete.classes' => 'classes',
            'view.classrooms' => 'classrooms',
            'create.classrooms' => 'classrooms',
            'update.classrooms' => 'classrooms',
            'delete.classrooms' => 'classrooms',
            'view.subjects' => 'subjects',
            'create.subjects' => 'subjects',
            'update.subjects' => 'subjects',
            'delete.subjects' => 'subjects',
            'view.curricula' => 'curricula',
            'create.curricula' => 'curricula',
            'update.curricula' => 'curricula',
            'delete.curricula' => 'curricula',
            'view.curriculum-subjects' => 'curriculum-subjects',
            'create.curriculum-subjects' => 'curriculum-subjects',
            'update.curriculum-subjects' => 'curriculum-subjects',
            'delete.curriculum-subjects' => 'curriculum-subjects',
            'view.class-enrollments' => 'class-enrollments',
            'create.class-enrollments' => 'class-enrollments',
            'update.class-enrollments' => 'class-enrollments',
            'delete.class-enrollments' => 'class-enrollments',
            'view.homeroom-assignments' => 'homeroom-assignments',
            'create.homeroom-assignments' => 'homeroom-assignments',
            'update.homeroom-assignments' => 'homeroom-assignments',
            'delete.homeroom-assignments' => 'homeroom-assignments',
            'view.teacher-assignments' => 'teacher-assignments',
            'create.teacher-assignments' => 'teacher-assignments',
            'update.teacher-assignments' => 'teacher-assignments',
            'delete.teacher-assignments' => 'teacher-assignments',
            'view.school-days' => 'school-days',
            'create.school-days' => 'school-days',
            'update.school-days' => 'school-days',
            'delete.school-days' => 'school-days',
            'view.period-slots' => 'period-slots',
            'create.period-slots' => 'period-slots',
            'update.period-slots' => 'period-slots',
            'delete.period-slots' => 'period-slots',
            'view.teacher-availabilities' => 'teacher-availabilities',
            'create.teacher-availabilities' => 'teacher-availabilities',
            'update.teacher-availabilities' => 'teacher-availabilities',
            'delete.teacher-availabilities' => 'teacher-availabilities',
            'view.schedule-configs' => 'schedule-configs',
            'create.schedule-configs' => 'schedule-configs',
            'update.schedule-configs' => 'schedule-configs',
            'delete.schedule-configs' => 'schedule-configs',
            'view.schedule-versions' => 'schedule-versions',
            'create.schedule-versions' => 'schedule-versions',
            'update.schedule-versions' => 'schedule-versions',
            'delete.schedule-versions' => 'schedule-versions',
            'review.schedule-versions' => 'schedule-versions',
            'publish.schedule-versions' => 'schedule-versions',
            'archive.schedule-versions' => 'schedule-versions',
            'view.schedules' => 'schedules',
            'create.schedules' => 'schedules',
            'update.schedules' => 'schedules',
            'delete.schedules' => 'schedules',
            'view.schedule-occurrences' => 'schedule-occurrences',
            'generate.schedule-occurrences' => 'schedule-occurrences',
            'cancel.schedule-occurrences' => 'schedule-occurrences',
            'view.teacher-schedule' => 'teacher-schedule',
            'view.student-attendances' => 'student-attendances',
            'record.student-attendances' => 'student-attendances',
            'submit.student-attendances' => 'student-attendances',
            'view-all.student-attendances' => 'student-attendances',
        ];

        foreach ($permissions as $name => $module) {
            Permission::updateOrCreate(
                ['name' => $name],
                [
                    'slug' => $name,
                    'module' => $module,
                    'guard_name' => 'web',
                    'description' => 'Permission '.$name,
                ]
            );
        }

        $rolePermissions = [
            'admin' => array_keys($permissions),
            'principal' => [
                'view.users',
                'view.school-profile',
                'view.academic-years',
                'view.semesters',
                'view.students',
                'view.guardians',
                'view.teachers',
                'view.departments',
                'view.competencies',
                'view.education-levels',
                'view.classes',
                'view.classrooms',
                'view.subjects',
                'view.curricula',
                'view.curriculum-subjects',
                'view.class-enrollments',
                'view.homeroom-assignments',
                'view.teacher-assignments',
                'view.school-days',
                'view.period-slots',
                'view.teacher-availabilities',
                'view.schedule-configs',
                'view.schedule-versions',
                'view.schedules',
                'view.schedule-occurrences',
                'view.student-attendances',
                'view-all.student-attendances',
            ],
            'curriculum' => [
                'view.school-profile',
                'view.academic-years',
                'view.semesters',
                'view.students',
                'view.departments',
                'view.competencies',
                'view.education-levels',
                'view.classes',
                'view.classrooms',
                'view.subjects',
                'view.curricula',
                'view.curriculum-subjects',
                'view.class-enrollments',
                'view.homeroom-assignments',
                'view.teacher-assignments',
                'view.school-days',
                'view.period-slots',
                'view.teacher-availabilities',
                'view.schedule-configs',
                'view.schedule-versions',
                'view.schedules',
                'view.schedule-occurrences',
                'view.student-attendances',
                'view-all.student-attendances',
            ],
            'teacher' => [
                'view.teacher-schedule',
                'view.student-attendances',
                'record.student-attendances',
                'submit.student-attendances',
            ],
            'homeroom_teacher' => [
                'view.teacher-schedule',
                'view.student-attendances',
                'record.student-attendances',
                'submit.student-attendances',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::updateOrCreate(
                ['name' => $roleName],
                [
                    'slug' => $roleName,
                    'guard_name' => 'web',
                    'description' => str($roleName)->replace('_', ' ')->title()->toString(),
                ]
            );

            $role->permissions()->sync(
                Permission::whereIn('name', $permissionNames)->pluck('id')
            );
        }

        // Assign admin role to the test user created by DatabaseSeeder
        $testUser = User::where('email', 'test@example.com')->first();

        if ($testUser) {
            $testUser->assignRole('admin');
        }
    }
}
