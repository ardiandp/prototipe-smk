@extends('layouts.adminlte')

@section('title', 'Tambah Wali Kelas')
@section('page_heading', 'Tambah Wali Kelas')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Cek Penugasan Aktif</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('homeroom-assignments.create') }}" class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label for="check_class_id" class="form-label">Pilih Kelas</label>
                        <select id="check_class_id" name="class_id" class="form-select">
                            <option value="">Pilih kelas untuk dicek</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected((string) $selectedClassId === (string) $class->id)>
                                    {{ $class->name }}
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

        <form method="POST" action="{{ route('homeroom-assignments.store') }}">
            @csrf
            @include('homeroom_assignments._form')
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Penugasan Aktif Saat Ini</h3>
            </div>
            <div class="card-body">
                @if ($existingAssignments->isNotEmpty())
                    @include('homeroom_assignments._existing_assignments')
                @else
                    <p class="text-muted mb-0">
                        Belum ada penugasan wali kelas aktif yang cocok untuk kelas dan tahun ajaran yang dipilih.
                        Pilih kelas pada form cek di atas lalu klik Tampilkan untuk melihat peringatan overlap.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
