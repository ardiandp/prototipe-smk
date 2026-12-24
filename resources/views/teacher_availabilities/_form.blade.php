@php
    $isEdit = isset($teacherAvailability);
    $currentTeacher = old('teacher_id', $isEdit ? $teacherAvailability->teacher_id : '');
    $currentDay = old('day_of_week', $isEdit ? $teacherAvailability->day_of_week : 1);
    $currentSlot = old('period_slot_id', $isEdit ? $teacherAvailability->period_slot_id : '');
    $currentAvailable = (bool) old('is_available', $isEdit ? $teacherAvailability->is_available : true);
    $currentReason = old('reason', $isEdit ? $teacherAvailability->reason : '');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Ketersediaan Guru</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="teacher_id" class="form-label">Guru</label>
                <select id="teacher_id" name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror" required>
                    <option value="">Pilih guru</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) $currentTeacher === (string) $teacher->id)>
                            {{ $teacher->full_name }} ({{ $teacher->employee_number ?: 'Tanpa nomor' }})
                        </option>
                    @endforeach
                </select>
                @error('teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="day_of_week" class="form-label">Hari</label>
                <select id="day_of_week" name="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
                    @foreach ($days as $value => $label)
                        <option value="{{ $value }}" @selected((string) $currentDay === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('day_of_week') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="period_slot_id" class="form-label">Slot Jam Pelajaran</label>
                <select id="period_slot_id" name="period_slot_id" class="form-select @error('period_slot_id') is-invalid @enderror" required>
                    <option value="">Pilih slot jam pelajaran</option>
                    @foreach ($periodSlots as $periodSlot)
                        <option value="{{ $periodSlot->id }}" @selected((string) $currentSlot === (string) $periodSlot->id)>
                            #{{ $periodSlot->period_number }} - {{ $periodSlot->name }}
                            ({{ $periodSlot->startTimeLabel() }} - {{ $periodSlot->endTimeLabel() }}, {{ $periodSlot->slotTypeLabel() }})
                        </option>
                    @endforeach
                </select>
                @error('period_slot_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="reason" class="form-label">Alasan (opsional)</label>
                <input type="text" id="reason" name="reason" value="{{ $currentReason }}" class="form-control @error('reason') is-invalid @enderror" maxlength="255" placeholder="contoh: Rapat dinas">
                @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-check mb-2">
            <input type="hidden" name="is_available" value="0">
            <input type="checkbox" id="is_available" name="is_available" value="1" class="form-check-input @error('is_available') is-invalid @enderror" @checked($currentAvailable)>
            <label for="is_available" class="form-check-label">Guru tersedia pada hari dan slot jam pelajaran ini</label>
            @error('is_available') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <p class="small text-muted mb-0">Hapus centang jika guru tidak tersedia. Slot yang tidak memiliki konfigurasi dianggap tersedia secara default.</p>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('teacher-availabilities.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
