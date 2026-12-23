<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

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

    Route::resource('academic-years', AcademicYearController::class)->except(['show']);
    Route::resource('semesters', SemesterController::class)->except(['show']);

    Route::patch('/students/{student}/deactivate', [StudentController::class, 'deactivate'])
        ->name('students.deactivate');
    Route::resource('students', StudentController::class);
    Route::resource('guardians', GuardianController::class);

    Route::patch('/teachers/{teacher}/deactivate', [TeacherController::class, 'deactivate'])
        ->name('teachers.deactivate');
    Route::resource('teachers', TeacherController::class);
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
