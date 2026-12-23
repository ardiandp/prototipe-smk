@php
    $isEdit = isset($department);
    $currentStatus = old('status', $isEdit ? ($department->status ? '1' : '0') : '1');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Jurusan</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="code" class="form-label">Kode</label>
                <input type="text" id="code" name="code" value="{{ old('code', $isEdit ? $department->code : '') }}" class="form-control @error('code') is-invalid @enderror" required>
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-8 mb-3">
                <label for="name" class="form-label">Nama Jurusan</label>
                <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $department->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi <span class="text-muted small">(opsional)</span></label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $isEdit ? $department->description : '') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="1" @selected($currentStatus === '1')>Aktif</option>
                <option value="0" @selected($currentStatus === '0')>Nonaktif</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
