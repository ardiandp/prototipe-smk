@extends('layouts.adminlte')

@section('title', 'Input Absensi')
@section('page_heading', 'Input Absensi')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title mb-1">Sesi Hari Ini</h3>
            <div class="small text-muted">
                {{ $dayName }}, {{ $date->format('d/m/Y') }}
                @if ($teacher)
                    &middot; {{ $teacher->full_name }} ({{ $teacher->employee_number ?? '-' }})
                @endif
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('view.teacher-schedule')
                <a href="{{ route('teacher-schedule.today') }}" class="btn btn-outline-secondary btn-sm">Jadwal Hari Ini</a>
            @endcan
        </div>
    </div>

    @if (! $viewAll && ! $teacher)
        <div class="card-body">
            <div class="alert alert-warning mb-0">
                Akun Anda belum tertaut ke data guru. Hubungi administrator untuk menautkan akun dengan data guru agar daftar sesi absensi dapat ditampilkan.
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
                        <th>Guru</th>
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
                            $actionLabel = match ($occurrence->status) {
                                'completed' => 'Lihat Absensi',
                                'cancelled' => 'Lihat Sesi',
                                default => 'Isi Absensi',
                            };
                        @endphp
                        <tr>
                            <td class="font-monospace fw-semibold">{{ $occurrence->timeRangeLabel() }}</td>
                            <td class="fw-semibold">{{ $occurrence->schoolClass?->name ?? '-' }}</td>
                            <td>{{ $occurrence->subject?->name ?? '-' }}</td>
                            <td>{{ $occurrence->classroom?->name ?? '-' }}</td>
                            <td>{{ $occurrence->teacher?->full_name ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $stateClass }}">{{ $occurrence->attendanceStateLabel() }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('student-attendances.entry', $occurrence) }}" class="btn btn-outline-primary btn-sm">{{ $actionLabel }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada sesi terjadwal untuk diabsen hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
