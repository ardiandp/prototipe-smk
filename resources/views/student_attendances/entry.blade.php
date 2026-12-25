@extends('layouts.adminlte')

@section('title', 'Absensi Sesi')
@section('page_heading', 'Absensi Sesi')

@section('content')
@php
    $submittedRecord = $existing->first(fn ($attendance) => $attendance->isSubmitted());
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
    $statusClass = fn (string $status): string => match ($status) {
        'present' => 'text-bg-success',
        'sick' => 'text-bg-warning',
        'absent' => 'text-bg-danger',
        'late' => 'text-bg-info',
        'permitted' => 'text-bg-primary',
        'excused' => 'text-bg-secondary',
        default => 'text-bg-light',
    };
@endphp

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title mb-1">Absensi Sesi</h3>
            <div class="small text-muted">
                {{ $occurrence->dayName() }}, {{ $occurrence->session_date?->format('d/m/Y') ?? '-' }}
                &middot; {{ $occurrence->timeRangeLabel() }}
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('student-attendances.index') }}" class="btn btn-outline-secondary btn-sm">Daftar Sesi</a>
            @can('view.teacher-schedule')
                <a href="{{ route('teacher-schedule.show', $occurrence) }}" class="btn btn-outline-primary btn-sm">Jadwal Saya</a>
            @endcan
        </div>
    </div>

    <div class="card-body border-bottom">
        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Kelas</div>
                <div class="fw-semibold">{{ $occurrence->schoolClass?->name ?? '-' }}</div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Mata Pelajaran</div>
                <div class="fw-semibold">{{ $occurrence->subject?->name ?? '-' }}</div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="small text-muted">Ruang</div>
                <div class="fw-semibold">{{ $occurrence->classroom?->name ?? '-' }}</div>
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
                <div class="small text-muted">Jumlah Siswa Efektif</div>
                <div class="fw-semibold">{{ $roster->count() }} siswa</div>
            </div>
            @if ($submittedRecord)
                <div class="col-md-6 col-xl-3">
                    <div class="small text-muted">Dikirim Pada</div>
                    <div class="fw-semibold">{{ $submittedRecord->submitted_at?->format('d/m/Y H:i') ?? '-' }}</div>
                </div>
            @endif
        </div>
    </div>

    @if ($occurrence->status === 'cancelled')
        <div class="card-body">
            <div class="alert alert-danger mb-0">
                <strong>Sesi dibatalkan:</strong> {{ $occurrence->cancellation_reason ?: '-' }}
                <div class="small mt-1">Absensi tidak dapat diisi untuk sesi yang dibatalkan.</div>
            </div>
        </div>
    @endif

    @if ($submitted)
        <div class="card-body pb-0">
            <div class="alert alert-success mb-0">
                Absensi sesi ini sudah dikirim dan dikunci. Perubahan data hanya dapat dilakukan melalui alur koreksi absensi.
            </div>
        </div>
    @elseif ($occurrence->status === 'scheduled' && $canRecord)
        <div class="card-body pb-0">
            <div class="alert alert-info mb-0">
                Semua siswa default berstatus <strong>Hadir</strong>. Periksa dan ubah status setiap siswa sebelum mengirim absensi.
                Anda dapat menyimpan draft terlebih dahulu; setelah dikirim, absensi terkunci.
            </div>
        </div>
    @elseif ($occurrence->status === 'scheduled' && ! $canRecord)
        <div class="card-body pb-0">
            <div class="alert alert-secondary mb-0">
                Anda memiliki akses baca-saja untuk sesi ini.
            </div>
        </div>
    @endif

    <div class="card-body">
        @if ($roster->isEmpty())
            <div class="alert alert-warning mb-0">
                Belum ada siswa dengan enrollment yang berlaku pada tanggal sesi ini.
            </div>
        @elseif ($canRecord && $occurrence->status === 'scheduled' && ! $submitted)
            <form method="POST" action="{{ route('student-attendances.submit', $occurrence) }}">
                @csrf

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="small text-muted">
                        Daftar siswa mengikuti enrollment kelas yang berlaku pada tanggal sesi {{ $occurrence->session_date?->format('d/m/Y') ?? '-' }}.
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm bulk-present-button">Tandai Semua Hadir</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th style="width: 220px;">Status Kehadiran</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roster as $student)
                                @php
                                    $attendance = $existing->get($student->id);
                                    $currentStatus = old("students.{$student->id}.status", $attendance?->status ?? 'present');
                                    $currentNotes = old("students.{$student->id}.notes", $attendance?->notes);
                                    $statusErrorKey = "students.{$student->id}.status";
                                    $notesErrorKey = "students.{$student->id}.notes";
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-monospace">{{ $student->nis ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $student->full_name }}</td>
                                    <td>
                                        <select
                                            name="students[{{ $student->id }}][status]"
                                            class="form-select form-select-sm attendance-status @error($statusErrorKey) is-invalid @enderror"
                                            required
                                        >
                                            @foreach (\App\Models\StudentAttendance::STATUS_LABELS as $value => $label)
                                                <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            name="students[{{ $student->id }}][notes]"
                                            value="{{ $currentNotes }}"
                                            maxlength="500"
                                            class="form-control form-control-sm @error($notesErrorKey) is-invalid @enderror"
                                            placeholder="Opsional"
                                        >
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="submit" formaction="{{ route('student-attendances.draft', $occurrence) }}" class="btn btn-outline-primary">Simpan Draft</button>
                    @if ($canSubmit)
                        <button
                            type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('Kirim absensi sesi ini? Setelah dikirim, absensi terkunci dan perubahan hanya melalui koreksi.')"
                        >
                            Kirim Absensi
                        </button>
                    @endif
                    <a href="{{ route('student-attendances.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 56px;">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Status Kehadiran</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roster as $student)
                            @php
                                $attendance = $existing->get($student->id);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="font-monospace">{{ $student->nis ?? '-' }}</td>
                                <td class="fw-semibold">{{ $student->full_name }}</td>
                                <td>
                                    @if ($attendance)
                                        <span class="badge {{ $statusClass($attendance->status) }}">{{ $attendance->statusLabel() }}</span>
                                        @if (! $attendance->isSubmitted())
                                            <span class="badge text-bg-light ms-1">Draft</span>
                                        @endif
                                    @else
                                        <span class="badge text-bg-light">Belum diabsen</span>
                                    @endif
                                </td>
                                <td>{{ $attendance?->notes ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
    document.querySelectorAll('.bulk-present-button').forEach(function (button) {
        button.addEventListener('click', function () {
            document.querySelectorAll('.attendance-status').forEach(function (select) {
                select.value = 'present';
            });
        });
    });
</script>
@endsection
