@extends('layouts.adminlte')

@section('title', 'Ketersediaan Guru')
@section('page_heading', 'Ketersediaan Guru')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Ketersediaan Guru</h3>
        @can('create.teacher-availabilities')
            <a href="{{ route('teacher-availabilities.create') }}" class="btn btn-primary btn-sm">Tambah Ketersediaan</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('teacher-availabilities.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-xl-3">
                <label for="q" class="form-label">Cari Guru / Alasan</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Guru Demo 1 atau rapat dinas">
            </div>
            <div class="col-md-6 col-xl-2">
                <label for="teacher_id" class="form-label">Guru</label>
                <select id="teacher_id" name="teacher_id" class="form-select">
                    <option value="">Semua guru</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) $teacherId === (string) $teacher->id)>{{ $teacher->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="day_of_week" class="form-label">Hari</label>
                <select id="day_of_week" name="day_of_week" class="form-select">
                    <option value="">Semua hari</option>
                    @foreach ($days as $value => $label)
                        <option value="{{ $value }}" @selected((string) $dayOfWeek === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="period_slot_id" class="form-label">Slot Jam</label>
                <select id="period_slot_id" name="period_slot_id" class="form-select">
                    <option value="">Semua slot</option>
                    @foreach ($periodSlots as $periodSlot)
                        <option value="{{ $periodSlot->id }}" @selected((string) $periodSlotId === (string) $periodSlot->id)>
                            {{ $periodSlot->period_number }} - {{ $periodSlot->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-xl-2">
                <label for="availability" class="form-label">Ketersediaan</label>
                <select id="availability" name="availability" class="form-select">
                    <option value="">Semua status</option>
                    <option value="1" @selected($availability === '1')>Tersedia</option>
                    <option value="0" @selected($availability === '0')>Tidak Tersedia</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('teacher-availabilities.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Guru</th>
                    <th>Hari</th>
                    <th>Slot Jam Pelajaran</th>
                    <th>Ketersediaan</th>
                    <th>Alasan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teacherAvailabilities as $teacherAvailability)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $teacherAvailability->teacher?->full_name ?? '-' }}</div>
                            <div class="small text-muted font-monospace">{{ $teacherAvailability->teacher?->employee_number ?? '-' }}</div>
                        </td>
                        <td>{{ $teacherAvailability->dayName() }}</td>
                        <td>
                            <div class="fw-semibold">{{ $teacherAvailability->periodSlot?->name ?? '-' }}</div>
                            <div class="small text-muted">
                                {{ $teacherAvailability->periodSlot?->startTimeLabel() ?? '-' }} - {{ $teacherAvailability->periodSlot?->endTimeLabel() ?? '-' }}
                                @if ($teacherAvailability->periodSlot)
                                    &middot; {{ $teacherAvailability->periodSlot->slotTypeLabel() }}
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $teacherAvailability->is_available ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $teacherAvailability->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        </td>
                        <td>{{ $teacherAvailability->reason ?: '-' }}</td>
                        <td class="text-end">
                            @can('update.teacher-availabilities')
                                <a href="{{ route('teacher-availabilities.edit', $teacherAvailability) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.teacher-availabilities')
                                <form method="POST" action="{{ route('teacher-availabilities.destroy', $teacherAvailability) }}" class="d-inline" onsubmit="return confirm('Hapus konfigurasi ketersediaan guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada konfigurasi ketersediaan guru yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
