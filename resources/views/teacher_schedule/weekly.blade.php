@extends('layouts.adminlte')

@section('title', 'Jadwal Mingguan Saya')
@section('page_heading', 'Jadwal Mingguan')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title mb-1">Jadwal Mingguan Saya</h3>
            <div class="small text-muted">
                {{ $weekStart->format('d/m/Y') }} &ndash; {{ $weekEnd->format('d/m/Y') }}
                @if ($teacher)
                    &middot; {{ $teacher->full_name }} ({{ $teacher->employee_number ?? '-' }})
                @endif
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-end gap-2">
            <a href="{{ route('teacher-schedule.today') }}" class="btn btn-outline-secondary btn-sm">Hari Ini</a>
            <a href="{{ route('teacher-schedule.weekly', ['week' => $previousWeek]) }}" class="btn btn-outline-primary btn-sm">&laquo; Minggu Sebelumnya</a>
            <a href="{{ route('teacher-schedule.weekly') }}" class="btn btn-outline-secondary btn-sm">Minggu Ini</a>
            <a href="{{ route('teacher-schedule.weekly', ['week' => $nextWeek]) }}" class="btn btn-outline-primary btn-sm">Minggu Berikutnya &raquo;</a>
        </div>
    </div>

    @if (! $teacher)
        <div class="card-body">
            <div class="alert alert-warning mb-0">
                Akun Anda belum tertaut ke data guru. Hubungi administrator untuk menautkan akun dengan data guru agar jadwal pribadi dapat ditampilkan.
            </div>
        </div>
    @else
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('teacher-schedule.weekly') }}" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label for="week" class="form-label">Pilih Tanggal dalam Minggu</label>
                    <input type="date" id="week" name="week" value="{{ $weekStart->toDateString() }}" class="form-control form-control-sm">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary btn-sm">Tampilkan</button>
                </div>
            </form>
        </div>

        <div class="card-body">
            <div class="row g-3">
                @foreach ($days as $day)
                    <div class="col-12 col-md-6 col-xl">
                        <div class="card h-100 mb-0 {{ $day['date']->isToday() ? 'border-primary' : '' }}">
                            <div class="card-header py-2">
                                <div class="fw-semibold">{{ $day['dayName'] }}</div>
                                <div class="small text-muted">{{ $day['date']->format('d/m/Y') }}</div>
                            </div>
                            <div class="card-body p-2">
                                @forelse ($day['occurrences'] as $occurrence)
                                    @php
                                        $stateClass = match ($occurrence->status) {
                                            'completed' => 'text-bg-success',
                                            'cancelled' => 'text-bg-danger',
                                            default => 'text-bg-warning',
                                        };
                                    @endphp
                                    <div class="border rounded p-2 mb-2 bg-light">
                                        <div class="small font-monospace fw-semibold">{{ $occurrence->timeRangeLabel() }}</div>
                                        <div class="fw-semibold small">{{ $occurrence->subject?->name ?? '-' }}</div>
                                        <div class="small">{{ $occurrence->schoolClass?->name ?? '-' }}</div>
                                        <div class="small text-muted">{{ $occurrence->classroom?->name ?? '-' }}</div>
                                        <div class="mt-1 d-flex flex-wrap justify-content-between align-items-center gap-1">
                                            <span class="badge {{ $stateClass }}">{{ $occurrence->attendanceStateLabel() }}</span>
                                            <a href="{{ route('teacher-schedule.show', $occurrence) }}" class="btn btn-outline-primary btn-sm py-0 px-2">Buka</a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="small text-muted">Tidak ada sesi.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
