@extends('layouts.adminlte')

@section('title', 'Slot Jam Pelajaran')
@section('page_heading', 'Slot Jam Pelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Slot Jam Pelajaran</h3>
        @can('create.period-slots')
            <a href="{{ route('period-slots.create') }}" class="btn btn-primary btn-sm">Tambah Slot</a>
        @endcan
    </div>
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('period-slots.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label">Cari Slot</label>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="contoh: Jam Ke-1 atau 2">
            </div>
            <div class="col-md-3">
                <label for="slot_type" class="form-label">Tipe Slot</label>
                <select id="slot_type" name="slot_type" class="form-select">
                    <option value="">Semua tipe</option>
                    @foreach (\App\Models\PeriodSlot::SLOT_TYPE_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($slotType === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="1" @selected($status === '1')>Aktif</option>
                    <option value="0" @selected($status === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('period-slots.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Slot</th>
                    <th>Nama</th>
                    <th>Waktu</th>
                    <th>Tipe</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($periodSlots as $periodSlot)
                    <tr>
                        <td class="font-monospace">{{ $periodSlot->period_number }}</td>
                        <td class="fw-semibold">{{ $periodSlot->name }}</td>
                        <td>{{ $periodSlot->startTimeLabel() }} - {{ $periodSlot->endTimeLabel() }}</td>
                        <td>
                            @php
                                $typeClass = match ($periodSlot->slot_type) {
                                    'lesson' => 'text-bg-primary',
                                    'break' => 'text-bg-warning',
                                    'ceremony' => 'text-bg-info',
                                    default => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $typeClass }}">{{ $periodSlot->slotTypeLabel() }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $periodSlot->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $periodSlot->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            @can('update.period-slots')
                                <a href="{{ route('period-slots.edit', $periodSlot) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.period-slots')
                                <form method="POST" action="{{ route('period-slots.destroy', $periodSlot) }}" class="d-inline" onsubmit="return confirm('Hapus slot jam pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada slot jam pelajaran yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
