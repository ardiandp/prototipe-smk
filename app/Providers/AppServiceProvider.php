<?php

namespace App\Providers;

use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $abilities = [
            'view.users',
            'create.users',
            'update.users',
            'delete.users',
            'view.roles',
            'create.roles',
            'update.roles',
            'delete.roles',
            'view.permissions',
            'create.permissions',
            'update.permissions',
            'delete.permissions',
            'view.school-profile',
            'update.school-profile',
            'view.home-page',
            'create.home-page',
            'update.home-page',
            'delete.home-page',
            'view.academic-years',
            'create.academic-years',
            'update.academic-years',
            'delete.academic-years',
            'view.semesters',
            'create.semesters',
            'update.semesters',
            'delete.semesters',
            'manage-closed-periods',
            'view.students',
            'create.students',
            'update.students',
            'delete.students',
            'view.guardians',
            'create.guardians',
            'update.guardians',
            'delete.guardians',
            'view.teachers',
            'create.teachers',
            'update.teachers',
            'delete.teachers',
            'view.departments',
            'create.departments',
            'update.departments',
            'delete.departments',
            'view.competencies',
            'create.competencies',
            'update.competencies',
            'delete.competencies',
            'view.education-levels',
            'create.education-levels',
            'update.education-levels',
            'delete.education-levels',
            'view.classes',
            'create.classes',
            'update.classes',
            'delete.classes',
            'view.classrooms',
            'create.classrooms',
            'update.classrooms',
            'delete.classrooms',
            'view.subjects',
            'create.subjects',
            'update.subjects',
            'delete.subjects',
            'view.curricula',
            'create.curricula',
            'update.curricula',
            'delete.curricula',
            'view.curriculum-subjects',
            'create.curriculum-subjects',
            'update.curriculum-subjects',
            'delete.curriculum-subjects',
            'view.class-enrollments',
            'create.class-enrollments',
            'update.class-enrollments',
            'delete.class-enrollments',
            'view.homeroom-assignments',
            'create.homeroom-assignments',
            'update.homeroom-assignments',
            'delete.homeroom-assignments',
            'view.teacher-assignments',
            'create.teacher-assignments',
            'update.teacher-assignments',
            'delete.teacher-assignments',
            'view.school-days',
            'create.school-days',
            'update.school-days',
            'delete.school-days',
            'view.period-slots',
            'create.period-slots',
            'update.period-slots',
            'delete.period-slots',
            'view.teacher-availabilities',
            'create.teacher-availabilities',
            'update.teacher-availabilities',
            'delete.teacher-availabilities',
            'view.schedule-configs',
            'create.schedule-configs',
            'update.schedule-configs',
            'delete.schedule-configs',
            'view.schedule-versions',
            'create.schedule-versions',
            'update.schedule-versions',
            'delete.schedule-versions',
            'review.schedule-versions',
            'publish.schedule-versions',
            'archive.schedule-versions',
            'view.schedules',
            'create.schedules',
            'update.schedules',
            'delete.schedules',
            'view.schedule-occurrences',
            'generate.schedule-occurrences',
            'cancel.schedule-occurrences',
            'view.teacher-schedule',
            'view.student-attendances',
            'record.student-attendances',
            'submit.student-attendances',
            'view-all.student-attendances',
        ];

        foreach ($abilities as $ability) {
            Gate::define($ability, fn (User $user): bool => $user->hasPermission($ability));
        }

        Gate::define('view-any-user', fn (User $user): bool => $user->hasPermission('view.users'));
        Gate::define('manage-roles', fn (User $user): bool => $user->hasPermission('view.roles'));

        View::composer('layouts.adminlte', function ($view): void {
            $view->with(
                'schoolProfile',
                Schema::hasTable('school_profiles') ? SchoolProfile::query()->first() : null
            );
        });
    }
}
