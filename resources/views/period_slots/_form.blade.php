@php
    $isEdit = isset($periodSlot);
    $currentStartTime = old('start_time', $isEdit ? substr((string) $periodSlot->start_time, 0, 5) : '');
    $currentEndTime = old('end_time', $isEdit ? substr((string) $periodSlot->end_time, 0, 5) : '');
    $currentSlotType = old('slot_type', $isEdit ? $periodSlot->slot_type : 'lesson');
    $currentActive = (bool) old('is_active', $isEdit ? $periodSlot->is_active : true);
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Slot Jam Pelajaran</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="period_number" class="form-label">Nomor Slot</label>
                <input type="number" id="period_number" name="period_number" min="1" value="{{ old('period_number', $isEdit ? $periodSlot->period_number : '') }}" class="form-control @error('period_number') is-invalid @enderror" required>
                @error('period_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-5 mb-3">
                <label for="name" class="form-label">Nama Slot</label>
                <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $periodSlot->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="slot_type" class="form-label">Tipe Slot</label>
                <select id="slot_type" name="slot_type" class="form-select @error('slot_type') is-invalid @enderror" required>
                    @foreach (\App\Models\PeriodSlot::SLOT_TYPE_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($currentSlotType === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('slot_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="start_time" class="form-label">Jam Mulai</label>
                <input type="time" id="start_time" name="start_time" value="{{ $currentStartTime }}" class="form-control @error('start_time') is-invalid @enderror" required>
                @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="end_time" class="form-label">Jam Selesai</label>
                <input type="time" id="end_time" name="end_time" value="{{ $currentEndTime }}" class="form-control @error('end_time') is-invalid @enderror" required>
                @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input @error('is_active') is-invalid @enderror" @checked($currentActive)>
            <label for="is_active" class="form-check-label">Slot aktif digunakan untuk penjadwalan</label>
            @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('period-slots.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
