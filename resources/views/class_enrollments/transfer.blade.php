@extends('layouts.adminlte')

@section('title', 'Transfer Enrollment Siswa')
@section('page_heading', 'Transfer Enrollment Siswa')

@section('content')
@php
    $currentClass = old('class_id', '');
    $currentSemester = old('semester_id', $classEnrollment->semester_id ?? '');
    $currentStartDate = old('start_date', $classEnrollment->start_date?->copy()->addDay()->format('Y-m-d') ?? '');
    $currentEndDate = old('end_date', '');
    $minStartDate = $classEnrollment->start_date?->copy()->addDay()->format('Y-m-d');
@endphp

<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('class-enrollments.transfer.store', $classEnrollment) }}">
            @csrf

            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Enrollment Asal</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Siswa</dt>
                        <dd class="col-sm-8">{{ $classEnrollment->student?->full_name ?? '-' }} ({{ $classEnrollment->student?->nis ?? '-' }})</dd>

                        <dt class="col-sm-4">Kelas Asal</dt>
                        <dd class="col-sm-8">{{ $classEnrollment->schoolClass?->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Tahun Ajaran</dt>
                        <dd class="col-sm-8">{{ $classEnrollment->academicYear?->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Semester</dt>
                        <dd class="col-sm-8">{{ $classEnrollment->semester?->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Tanggal Mulai</dt>
                        <dd class="col-sm-8">{{ $classEnrollment->start_date?->format('d/m/Y') ?? '-' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tujuan Transfer</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-3">
                        Enrollment asal akan ditutup dengan status <strong>transferred</strong> dan tanggal akhir
                        sehari sebelum tanggal mulai baru. Enrollment baru akan dibuat dengan status <strong>active</strong>.
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="class_id" class="form-label">Kelas Tujuan</label>
                            <select id="class_id" name="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                                <option value="">Pilih kelas tujuan</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected((string) $currentClass === (string) $class->id)>
                                        {{ $class->name }} - {{ $class->competency?->name ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="semester_id" class="form-label">Semester <span class="text-muted small">(opsional)</span></label>
                            <select id="semester_id" name="semester_id" class="form-select @error('semester_id') is-invalid @enderror">
                                <option value="">Tanpa semester</option>
                                @foreach ($semesters as $semester)
                                    <option value="{{ $semester->id }}" @selected((string) $currentSemester === (string) $semester->id)>
                                        {{ $semester->name }} ({{ ucfirst($semester->status) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Tanggal Mulai Baru</label>
                            <input type="date" id="start_date" name="start_date" value="{{ $currentStartDate }}" min="{{ $minStartDate }}" class="form-control @error('start_date') is-invalid @enderror" required>
                            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Tanggal Akhir Baru <span class="text-muted small">(opsional)</span></label>
                            <input type="date" id="end_date" name="end_date" value="{{ $currentEndDate }}" class="form-control @error('end_date') is-invalid @enderror">
                            @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="notes" class="form-label">Catatan Transfer <span class="text-muted small">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: penyesuaian kompetensi keahlian">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="card-footer d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Transfer Enrollment</button>
                    <a href="{{ route('class-enrollments.show', $classEnrollment) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Ketentuan Transfer</h3>
            </div>
            <div class="card-body">
                <ul class="mb-0 ps-3">
                    <li>Kelas tujuan harus berbeda dari kelas asal dan berstatus aktif.</li>
                    <li>Tanggal mulai baru harus setelah tanggal mulai enrollment asal.</li>
                    <li>Semester tujuan harus berada pada tahun ajaran yang sama.</li>
                    <li>Enrollment lama tetap tersimpan sebagai riwayat.</li>
                    <li>Tidak boleh ada enrollment aktif lain yang beririsan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
