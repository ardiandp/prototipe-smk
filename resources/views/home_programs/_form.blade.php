<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label for="title" class="form-label">Judul Program</label>
            <input type="text" id="title" name="title" value="{{ old('title', $program?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea id="description" name="description" rows="2" class="form-control @error('description') is-invalid @enderror">{{ old('description', $program?->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="icon" class="form-label">Ikon (Font Awesome)</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $program?->icon) }}" class="form-control @error('icon') is-invalid @enderror" placeholder="fas fa-server">
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="sort_order" class="form-label">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $program?->sort_order ?? 0) }}" class="form-control" min="0">
            </div>
        </div>

        <div class="form-check mb-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $program?->is_active ?? true))>
            <label for="is_active" class="form-check-label">Aktif</label>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('home-programs.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
