<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label for="title" class="form-label">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title', $card?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <input type="text" id="description" name="description" value="{{ old('description', $card?->description) }}" class="form-control @error('description') is-invalid @enderror">
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="icon" class="form-label">Ikon (Font Awesome)</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $card?->icon) }}" class="form-control @error('icon') is-invalid @enderror" placeholder="fas fa-laptop">
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="color" class="form-label">Warna</label>
                <select id="color" name="color" class="form-select @error('color') is-invalid @enderror" required>
                    @foreach (\App\Models\HomeQuickAccessCard::COLORS as $color)
                        <option value="{{ $color }}" @selected(old('color', $card?->color ?? 'blue') === $color)>{{ ucfirst($color) }}</option>
                    @endforeach
                </select>
                @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="sort_order" class="form-label">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $card?->sort_order ?? 0) }}" class="form-control" min="0">
            </div>
        </div>

        <div class="form-check mb-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $card?->is_active ?? true))>
            <label for="is_active" class="form-check-label">Aktif</label>
        </div>
        <small class="text-muted d-block mb-3">Contoh ikon: <code>fas fa-laptop</code>, <code>fas fa-book-open</code>, <code>fas fa-user-chart</code>.</small>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('home-quick-access-cards.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
