<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ClassEnrollmentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\CurriculumSubjectController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EducationLevelController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeLinkController;
use App\Http\Controllers\HomeNewsController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\HomeProgramController;
use App\Http\Controllers\HomeQuickAccessCardController;
use App\Http\Controllers\HomeroomAssignmentController;
use App\Http\Controllers\PeriodSlotController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ScheduleConfigController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ScheduleOccurrenceController;
use App\Http\Controllers\ScheduleVersionController;
use App\Http\Controllers\SchoolDayController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\StudentAttendanceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherAssignmentController;
use App\Http\Controllers\TeacherAvailabilityController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherScheduleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/test-layout', function () {
    return view('pages.layout-test');
})->name('test.layout');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('users', UserController::class)->only(['index', 'edit', 'update']);
    Route::resource('roles', RoleController::class)->only(['index', 'edit', 'update']);
    Route::resource('permissions', PermissionController::class)->except(['show']);

    Route::get('/school-profile', [SchoolProfileController::class, 'show'])->name('school-profile.show');
    Route::get('/school-profile/edit', [SchoolProfileController::class, 'edit'])->name('school-profile.edit');
    Route::put('/school-profile', [SchoolProfileController::class, 'update'])->name('school-profile.update');

    Route::get('/home-page', [HomePageController::class, 'edit'])->name('home-page.edit');
    Route::put('/home-page', [HomePageController::class, 'update'])->name('home-page.update');
    Route::resource('home-quick-access-cards', HomeQuickAccessCardController::class)->except(['show']);
    Route::resource('home-programs', HomeProgramController::class)->except(['show']);
    Route::resource('home-news', HomeNewsController::class)->except(['show']);
    Route::resource('home-links', HomeLinkController::class)->except(['show']);

    Route::resource('academic-years', AcademicYearController::class)->except(['show']);
    Route::resource('semesters', SemesterController::class)->except(['show']);

    Route::patch('/students/{student}/deactivate', [StudentController::class, 'deactivate'])
        ->name('students.deactivate');
    Route::resource('students', StudentController::class);
    Route::resource('guardians', GuardianController::class);

    Route::patch('/teachers/{teacher}/deactivate', [TeacherController::class, 'deactivate'])
        ->name('teachers.deactivate');
    Route::resource('teachers', TeacherController::class);

    Route::patch('/departments/{department}/deactivate', [DepartmentController::class, 'deactivate'])
        ->name('departments.deactivate');
    Route::resource('departments', DepartmentController::class)->except(['show']);

    Route::patch('/competencies/{competency}/deactivate', [CompetencyController::class, 'deactivate'])
        ->name('competencies.deactivate');
    Route::resource('competencies', CompetencyController::class)->except(['show']);

    Route::resource('education-levels', EducationLevelController::class)->except(['show']);

    Route::patch('/classes/{schoolClass}/deactivate', [ClassController::class, 'deactivate'])
        ->name('classes.deactivate');
    Route::resource('classes', ClassController::class)->parameters(['classes' => 'schoolClass']);

    Route::patch('/classrooms/{classroom}/deactivate', [ClassroomController::class, 'deactivate'])
        ->name('classrooms.deactivate');
    Route::resource('classrooms', ClassroomController::class)->except(['show']);

    Route::patch('/subjects/{subject}/deactivate', [SubjectController::class, 'deactivate'])
        ->name('subjects.deactivate');
    Route::resource('subjects', SubjectController::class)->except(['show']);

    Route::resource('curricula', CurriculumController::class);
    Route::resource('curriculum-subjects', CurriculumSubjectController::class)->except(['show']);

    Route::get('/class-enrollments/{classEnrollment}/transfer', [ClassEnrollmentController::class, 'transferForm'])
        ->name('class-enrollments.transfer');
    Route::post('/class-enrollments/{classEnrollment}/transfer', [ClassEnrollmentController::class, 'transfer'])
        ->name('class-enrollments.transfer.store');
    Route::resource('class-enrollments', ClassEnrollmentController::class);
    Route::resource('homeroom-assignments', HomeroomAssignmentController::class);
    Route::resource('teacher-assignments', TeacherAssignmentController::class);
    Route::resource('school-days', SchoolDayController::class)->except(['show']);
    Route::resource('period-slots', PeriodSlotController::class)->except(['show']);
    Route::resource('teacher-availabilities', TeacherAvailabilityController::class)->except(['show']);
    Route::resource('schedule-configs', ScheduleConfigController::class);
    Route::resource('schedule-versions', ScheduleVersionController::class)->except(['show']);
    Route::post('/schedule-versions/{scheduleVersion}/submit-review', [ScheduleVersionController::class, 'submitReview'])->name('schedule-versions.submit-review');
    Route::post('/schedule-versions/{scheduleVersion}/return-to-draft', [ScheduleVersionController::class, 'returnToDraft'])->name('schedule-versions.return-to-draft');
    Route::get('/schedule-versions/{scheduleVersion}/publish-confirm', [ScheduleVersionController::class, 'publishConfirm'])->name('schedule-versions.publish-confirm');
    Route::post('/schedule-versions/{scheduleVersion}/publish', [ScheduleVersionController::class, 'publish'])->name('schedule-versions.publish');
    Route::post('/schedule-versions/{scheduleVersion}/archive', [ScheduleVersionController::class, 'archive'])->name('schedule-versions.archive');
    Route::get('/schedules/conflicts', [ScheduleController::class, 'conflicts'])->name('schedules.conflicts');
    Route::resource('schedules', ScheduleController::class)->except(['show']);
    Route::get('/schedule-occurrences', [ScheduleOccurrenceController::class, 'index'])->name('schedule-occurrences.index');
    Route::get('/schedule-occurrences/create', [ScheduleOccurrenceController::class, 'create'])->name('schedule-occurrences.create');
    Route::post('/schedule-occurrences/generate', [ScheduleOccurrenceController::class, 'generate'])->name('schedule-occurrences.generate');
    Route::post('/schedule-occurrences/{scheduleOccurrence}/cancel', [ScheduleOccurrenceController::class, 'cancel'])->name('schedule-occurrences.cancel');

    Route::get('/teacher-schedule', [TeacherScheduleController::class, 'today'])->name('teacher-schedule.today');
    Route::get('/teacher-schedule/weekly', [TeacherScheduleController::class, 'weekly'])->name('teacher-schedule.weekly');
    Route::get('/teacher-schedule/{scheduleOccurrence}', [TeacherScheduleController::class, 'show'])->name('teacher-schedule.show');

    Route::get('/student-attendances', [StudentAttendanceController::class, 'index'])->name('student-attendances.index');
    Route::get('/student-attendances/{scheduleOccurrence}', [StudentAttendanceController::class, 'entry'])->name('student-attendances.entry');
    Route::post('/student-attendances/{scheduleOccurrence}/draft', [StudentAttendanceController::class, 'draft'])->name('student-attendances.draft');
    Route::post('/student-attendances/{scheduleOccurrence}/submit', [StudentAttendanceController::class, 'submit'])->name('student-attendances.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/portal', function () {
        return view('portal.dashboard');
    })->name('portal.dashboard');

    Route::get('/portal/students', [StudentController::class, 'index'])->name('portal.students');
    Route::get('/portal/students/{student}', [StudentController::class, 'show'])->name('portal.students.show');
});

require __DIR__.'/auth.php';
