@extends('layouts.adminlte')

@section('title', 'Jadwal Hari Ini')
@section('page_heading', 'Jadwal Hari Ini')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title mb-1">Jadwal Hari Ini</h3>
            <div class="small text-muted">
                {{ \App\Models\SchoolDay::DAY_NAMES[$date->dayOfWeekIso] ?? $date->format('l') }}, {{ $date->format('d/m/Y') }}
                @if ($teacher)
                    &middot; {{ $teacher->full_name }} ({{ $teacher->employee_number ?? '-' }})
                @endif
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('teacher-schedule.weekly') }}" class="btn btn-outline-primary btn-sm">Jadwal Mingguan</a>
        </div>
    </div>

    @if (! $teacher)
        <div class="card-body">
            <div class="alert alert-warning mb-0">
                Akun Anda belum tertaut ke data guru. Hubungi administrator untuk menautkan akun dengan data guru agar jadwal pribadi dapat ditampilkan.
            </div>
        </div>
    @else
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Ruang</th>
                        <th>Status Kehadiran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($occurrences as $occurrence)
                        @php
                            $stateClass = match ($occurrence->status) {
                                'completed' => 'text-bg-success',
                                'cancelled' => 'text-bg-danger',
                                default => 'text-bg-warning',
                            };
                        @endphp
                        <tr>
                            <td class="font-monospace fw-semibold">{{ $occurrence->timeRangeLabel() }}</td>
                            <td class="fw-semibold">{{ $occurrence->schoolClass?->name ?? '-' }}</td>
                            <td>{{ $occurrence->subject?->name ?? '-' }}</td>
                            <td>{{ $occurrence->classroom?->name ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $stateClass }}">{{ $occurrence->attendanceStateLabel() }}</span>
                                @if ($occurrence->status === 'cancelled' && filled($occurrence->cancellation_reason))
                                    <div class="small text-muted mt-1">{{ $occurrence->cancellation_reason }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('teacher-schedule.show', $occurrence) }}" class="btn btn-outline-primary btn-sm">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada sesi terjadwal untuk hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
