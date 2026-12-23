@php
    $isEdit = isset($classroom);
    $currentStatus = old('status', $isEdit ? ($classroom->status ? '1' : '0') : '1');
    $currentType = old('room_type', $isEdit ? $classroom->room_type : 'classroom');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Ruang</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="code" class="form-label">Kode Ruang</label>
                <input type="text" id="code" name="code" value="{{ old('code', $isEdit ? $classroom->code : '') }}" class="form-control @error('code') is-invalid @enderror" required>
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-8 mb-3">
                <label for="name" class="form-label">Nama Ruang</label>
                <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $classroom->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="room_type" class="form-label">Tipe Ruang</label>
                <select id="room_type" name="room_type" class="form-select @error('room_type') is-invalid @enderror" required>
                    @foreach (\App\Models\Classroom::ROOM_TYPES as $option)
                        <option value="{{ $option }}" @selected($currentType === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
                @error('room_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="capacity" class="form-label">Kapasitas</label>
                <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $isEdit ? $classroom->capacity : 32) }}" class="form-control @error('capacity') is-invalid @enderror" required>
                @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="1" @selected($currentStatus === '1')>Aktif</option>
                    <option value="0" @selected($currentStatus === '0')>Nonaktif</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Lokasi <span class="text-muted small">(opsional)</span></label>
            <input type="text" id="location" name="location" value="{{ old('location', $isEdit ? $classroom->location : '') }}" class="form-control @error('location') is-invalid @enderror">
            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('classrooms.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
