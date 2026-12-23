@php
    $isEdit = isset($competency);
    $currentStatus = old('status', $isEdit ? ($competency->status ? '1' : '0') : '1');
    $currentDepartment = old('department_id', $isEdit ? $competency->department_id : '');
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Kompetensi Keahlian</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="department_id" class="form-label">Jurusan</label>
                <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                    <option value="">Pilih jurusan</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) $currentDepartment === (string) $department->id)>{{ $department->code }} - {{ $department->name }}</option>
                    @endforeach
                </select>
                @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="code" class="form-label">Kode</label>
                <input type="text" id="code" name="code" value="{{ old('code', $isEdit ? $competency->code : '') }}" class="form-control @error('code') is-invalid @enderror" required>
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Kompetensi Keahlian</label>
            <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $competency->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi <span class="text-muted small">(opsional)</span></label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $isEdit ? $competency->description : '') }}</textarea>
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
        <a href="{{ route('competencies.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
