@php
    $isEdit = isset($schoolDay);
    $currentDayOfWeek = old('day_of_week', $isEdit ? $schoolDay->day_of_week : 1);
    $currentSortOrder = old('sort_order', $isEdit ? $schoolDay->sort_order : 1);
    $currentActive = (bool) old('is_active', $isEdit ? $schoolDay->is_active : true);
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Hari Sekolah</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="day_of_week" class="form-label">Hari</label>
                <select id="day_of_week" name="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
                    @foreach (\App\Models\SchoolDay::DAY_NAMES as $dayNumber => $dayName)
                        <option value="{{ $dayNumber }}" @selected((string) $currentDayOfWeek === (string) $dayNumber)>
                            {{ $dayNumber }} - {{ $dayName }}
                        </option>
                    @endforeach
                </select>
                @error('day_of_week') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-5 mb-3">
                <label for="name" class="form-label">Nama Hari</label>
                <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $schoolDay->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3 mb-3">
                <label for="sort_order" class="form-label">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" min="1" value="{{ $currentSortOrder }}" class="form-control @error('sort_order') is-invalid @enderror" required>
                @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input @error('is_active') is-invalid @enderror" @checked($currentActive)>
            <label for="is_active" class="form-check-label">Hari aktif digunakan untuk penjadwalan</label>
            @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('school-days.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
