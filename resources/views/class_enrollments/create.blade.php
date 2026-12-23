@extends('layouts.adminlte')

@section('title', 'Tambah Enrollment Siswa')
@section('page_heading', 'Tambah Enrollment Siswa')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Cek Enrollment Aktif</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('class-enrollments.create') }}" class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label for="check_student_id" class="form-label">Pilih Siswa</label>
                        <select id="check_student_id" name="student_id" class="form-select">
                            <option value="">Pilih siswa untuk dicek</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected((string) $selectedStudentId === (string) $student->id)>
                                    {{ $student->nis }} - {{ $student->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="check_academic_year_id" class="form-label">Tahun Ajaran</label>
                        <select id="check_academic_year_id" name="academic_year_id" class="form-select">
                            <option value="">Semua tahun ajaran</option>
                            @foreach ($academicYears as $academicYear)
                                <option value="{{ $academicYear->id }}" @selected((string) $selectedAcademicYearId === (string) $academicYear->id)>{{ $academicYear->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-info">Tampilkan</button>
                    </div>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('class-enrollments.store') }}">
            @csrf
            @include('class_enrollments._form')
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Enrollment Aktif Saat Ini</h3>
            </div>
            <div class="card-body">
                @if ($existingEnrollments->isNotEmpty())
                    @include('class_enrollments._existing_enrollments')
                @else
                    <p class="text-muted mb-0">
                        Belum ada enrollment aktif yang cocok untuk siswa dan periode yang dipilih.
                        Pilih siswa pada form cek di atas lalu klik Tampilkan untuk melihat peringatan overlap.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
