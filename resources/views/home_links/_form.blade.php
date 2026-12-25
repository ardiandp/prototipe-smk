<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="type" class="form-label">Tipe</label>
                <select id="type" name="type" class="form-select" required>
                    <option value="footer" @selected(old('type', $link?->type ?? 'footer') === 'footer')>Tautan Footer</option>
                    <option value="social" @selected(old('type', $link?->type ?? 'footer') === 'social')>Media Sosial</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="label" class="form-label">Label</label>
                <input type="text" id="label" name="label" value="{{ old('label', $link?->label) }}" class="form-control @error('label') is-invalid @enderror" required>
                @error('label') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="icon" class="form-label">Ikon (Font Awesome)</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $link?->icon) }}" class="form-control @error('icon') is-invalid @enderror" placeholder="fab fa-instagram">
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="url" class="form-label">URL</label>
                <input type="text" id="url" name="url" value="{{ old('url', $link?->url) }}" class="form-control @error('url') is-invalid @enderror" placeholder="https://...">
                @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="sort_order" class="form-label">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $link?->sort_order ?? 0) }}" class="form-control" min="0">
            </div>
        </div>

        <div class="form-check mb-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $link?->is_active ?? true))>
            <label for="is_active" class="form-check-label">Aktif</label>
        </div>
        <small class="text-muted">Untuk media sosial, label dipakai sebagai teks alternatif (aria-label). Contoh ikon: <code>fab fa-facebook-f</code>, <code>fab fa-instagram</code>, <code>fab fa-youtube</code>, <code>fab fa-tiktok</code>.</small>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('home-links.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
