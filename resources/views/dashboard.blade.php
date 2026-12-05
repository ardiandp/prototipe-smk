@extends('layouts.adminlte')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Selamat datang, {{ auth()->user()->name }}</h3>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    Anda masuk ke prototipe SIM-SMK. Menu di samping hanya menampilkan modul yang boleh Anda akses.
                </p>
                <p class="text-muted mb-0">
                    {{ $schoolProfile?->name ?? 'Profil sekolah belum diisi.' }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Akses Cepat</h3>
            </div>
            <div class="card-body d-grid gap-2">
                @can('view.academic-years')
                    @if (Route::has('academic-years.index'))
                        <a href="{{ route('academic-years.index') }}" class="btn btn-outline-primary btn-sm">Tahun Ajaran</a>
                    @endif
                @endcan
                    @can('view.semesters')
                    @if (Route::has('semesters.index'))
                        <a href="{{ route('semesters.index') }}" class="btn btn-outline-primary btn-sm">Semester</a>
                    @endif
                @endcan
                @can('view.students')
                    @if (Route::has('students.index'))
                        <a href="{{ route('students.index') }}" class="btn btn-outline-primary btn-sm">Siswa</a>
                    @endif
                @endcan
                @can('view.guardians')
                    @if (Route::has('guardians.index'))
                        <a href="{{ route('guardians.index') }}" class="btn btn-outline-secondary btn-sm">Wali</a>
                    @endif
                @endcan
                @can('view.teachers')
                    @if (Route::has('teachers.index'))
                        <a href="{{ route('teachers.index') }}" class="btn btn-outline-primary btn-sm">Guru</a>
                    @endif
                @endcan
                @can('view.school-profile')
                    @if (Route::has('school-profile.show'))
                        <a href="{{ route('school-profile.show') }}" class="btn btn-outline-secondary btn-sm">Profil Sekolah</a>
                    @endif
                @endcan
                @can('view.users')
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">Pengguna</a>
                @endcan
                @can('view.roles')
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary btn-sm">Role</a>
                @endcan
                @can('view.permissions')
                    <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary btn-sm">Permission</a>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
