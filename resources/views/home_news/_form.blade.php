<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label for="title" class="form-label">Judul Berita</label>
            <input type="text" id="title" name="title" value="{{ old('title', $news?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="badge_label" class="form-label">Label Kategori</label>
                <input type="text" id="badge_label" name="badge_label" value="{{ old('badge_label', $news?->badge_label) }}" class="form-control @error('badge_label') is-invalid @enderror" placeholder="Prestasi">
                @error('badge_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="badge_color" class="form-label">Warna Kategori</label>
                <select id="badge_color" name="badge_color" class="form-select" required>
                    @foreach (\App\Models\HomeNews::COLORS as $color)
                        <option value="{{ $color }}" @selected(old('badge_color', $news?->badge_color ?? 'green') === $color)>{{ ucfirst($color) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="published_date" class="form-label">Tanggal</label>
                <input type="date" id="published_date" name="published_date" value="{{ old('published_date', $news?->published_date?->format('Y-m-d')) }}" class="form-control">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="icon" class="form-label">Ikon (Font Awesome)</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $news?->icon) }}" class="form-control" placeholder="fas fa-trophy">
            </div>
            <div class="col-md-8 mb-3">
                <label for="url" class="form-label">URL Berita</label>
                <input type="text" id="url" name="url" value="{{ old('url', $news?->url) }}" class="form-control @error('url') is-invalid @enderror" placeholder="# atau https://...">
                @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="sort_order" class="form-label">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $news?->sort_order ?? 0) }}" class="form-control" min="0">
            </div>
        </div>

        <div class="form-check mb-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $news?->is_active ?? true))>
            <label for="is_active" class="form-check-label">Aktif</label>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('home-news.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
