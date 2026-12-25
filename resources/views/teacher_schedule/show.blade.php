@extends('layouts.adminlte')

@section('title', 'Detail Sesi')
@section('page_heading', 'Detail Sesi')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title mb-1">Detail Sesi</h3>
            <div class="small text-muted">{{ $teacher->full_name }} ({{ $teacher->employee_number ?? '-' }})</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('view.student-attendances')
                <a href="{{ route('student-attendances.entry', $occurrence) }}" class="btn btn-primary btn-sm">Absensi Sesi</a>
            @endcan
            <a href="{{ route('teacher-schedule.today') }}" class="btn btn-outline-secondary btn-sm">Jadwal Hari Ini</a>
            <a href="{{ route('teacher-schedule.weekly', ['week' => $weekStart]) }}" class="btn btn-outline-primary btn-sm">Jadwal Mingguan</a>
        </div>
    </div>

    @php
        $occurrenceStatusClass = match ($occurrence->status) {
            'completed' => 'text-bg-success',
            'cancelled' => 'text-bg-danger',
            default => 'text-bg-info',
        };

        $attendanceStateClass = match ($occurrence->status) {
            'completed' => 'text-bg-success',
            'cancelled' => 'text-bg-danger',
            default => 'text-bg-warning',
        };
    @endphp

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Tanggal</div>
                <div class="fw-semibold">
                    {{ $occurrence->dayName() }}, {{ $occurrence->session_date?->format('d/m/Y') ?? '-' }}
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Waktu</div>
                <div class="fw-semibold font-monospace">{{ $occurrence->timeRangeLabel() }}</div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Kelas</div>
                <div class="fw-semibold">{{ $occurrence->schoolClass?->name ?? '-' }}</div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Ruang</div>
                <div class="fw-semibold">{{ $occurrence->classroom?->name ?? '-' }}</div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Mata Pelajaran</div>
                <div class="fw-semibold">{{ $occurrence->subject?->name ?? '-' }}</div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Guru</div>
                <div class="fw-semibold">{{ $occurrence->teacher?->full_name ?? '-' }}</div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Status Sesi</div>
                <span class="badge {{ $occurrenceStatusClass }}">{{ $occurrence->statusLabel() }}</span>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Status Kehadiran</div>
                <span class="badge {{ $attendanceStateClass }}">{{ $occurrence->attendanceStateLabel() }}</span>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Sumber Jadwal</div>
                <div class="fw-semibold">{{ $occurrence->schedule?->scheduleVersion?->scheduleConfig?->name ?? '-' }}</div>
                <div class="small text-muted">
                    {{ $occurrence->schedule?->scheduleVersion ? 'v'.$occurrence->schedule->scheduleVersion->version_number : '-' }}
                </div>
            </div>
        </div>

        @if ($occurrence->status === 'cancelled')
            <div class="alert alert-danger mt-3 mb-0">
                <strong>Alasan pembatalan:</strong> {{ $occurrence->cancellation_reason ?: '-' }}
            </div>
        @endif

        <div class="alert alert-info mt-3 mb-0">
            Sesi ini hanya dapat dibuka oleh guru yang ditugaskan.
        </div>
    </div>
</div>
@endsection
