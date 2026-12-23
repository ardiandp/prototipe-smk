@php
    $isEdit = isset($educationLevel);
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Tingkat Pendidikan</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="code" class="form-label">Kode</label>
                <input type="text" id="code" name="code" value="{{ old('code', $isEdit ? $educationLevel->code : '') }}" class="form-control @error('code') is-invalid @enderror" required>
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-5 mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $educationLevel->name : '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3 mb-3">
                <label for="sort_order" class="form-label">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" min="1" value="{{ old('sort_order', $isEdit ? $educationLevel->sort_order : 1) }}" class="form-control @error('sort_order') is-invalid @enderror" required>
                @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('education-levels.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
