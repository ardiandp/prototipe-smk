@extends('layouts.adminlte')

@section('title', 'Pengaturan Halaman Depan')
@section('page_heading', 'Pengaturan Halaman Depan')

@section('content')
<form method="POST" action="{{ route('home-page.update') }}">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Identitas &amp; Hero</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="browser_title" class="form-label">Judul Halaman (Browser)</label>
                            <input type="text" id="browser_title" name="browser_title" value="{{ old('browser_title', $home->browser_title) }}" class="form-control @error('browser_title') is-invalid @enderror" required>
                            @error('browser_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="brand_name" class="form-label">Nama Brand / Logo Teks</label>
                            <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $home->brand_name) }}" class="form-control @error('brand_name') is-invalid @enderror" required>
                            @error('brand_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="hero_title" class="form-label">Judul Hero</label>
                        <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $home->hero_title) }}" class="form-control @error('hero_title') is-invalid @enderror">
                        @error('hero_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="hero_description" class="form-label">Deskripsi Hero</label>
                        <textarea id="hero_description" name="hero_description" rows="3" class="form-control @error('hero_description') is-invalid @enderror">{{ old('hero_description', $home->hero_description) }}</textarea>
                        @error('hero_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="hero_primary_label" class="form-label">Label Tombol Utama</label>
                            <input type="text" id="hero_primary_label" name="hero_primary_label" value="{{ old('hero_primary_label', $home->hero_primary_label) }}" class="form-control @error('hero_primary_label') is-invalid @enderror">
                            @error('hero_primary_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hero_primary_url" class="form-label">URL Tombol Utama</label>
                            <input type="text" id="hero_primary_url" name="hero_primary_url" value="{{ old('hero_primary_url', $home->hero_primary_url) }}" class="form-control @error('hero_primary_url') is-invalid @enderror" placeholder="# atau https://...">
                            @error('hero_primary_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hero_secondary_label" class="form-label">Label Tombol Kedua</label>
                            <input type="text" id="hero_secondary_label" name="hero_secondary_label" value="{{ old('hero_secondary_label', $home->hero_secondary_label) }}" class="form-control @error('hero_secondary_label') is-invalid @enderror">
                            @error('hero_secondary_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hero_secondary_url" class="form-label">URL Tombol Kedua</label>
                            <input type="text" id="hero_secondary_url" name="hero_secondary_url" value="{{ old('hero_secondary_url', $home->hero_secondary_url) }}" class="form-control @error('hero_secondary_url') is-invalid @enderror" placeholder="# atau https://...">
                            @error('hero_secondary_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hero_image_url" class="form-label">URL Gambar Hero (opsional)</label>
                            <input type="text" id="hero_image_url" name="hero_image_url" value="{{ old('hero_image_url', $home->hero_image_url) }}" class="form-control @error('hero_image_url') is-invalid @enderror">
                            @error('hero_image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hero_image_caption" class="form-label">Keterangan Placeholder Hero</label>
                            <input type="text" id="hero_image_caption" name="hero_image_caption" value="{{ old('hero_image_caption', $home->hero_image_caption) }}" class="form-control @error('hero_image_caption') is-invalid @enderror">
                            @error('hero_image_caption') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Judul Bagian &amp; Footer</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="quick_access_heading" class="form-label">Judul Bagian Akses Cepat</label>
                            <input type="text" id="quick_access_heading" name="quick_access_heading" value="{{ old('quick_access_heading', $home->quick_access_heading) }}" class="form-control" placeholder="Kosongkan untuk tidak menampilkan judul">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="programs_heading" class="form-label">Judul Program Keahlian</label>
                            <input type="text" id="programs_heading" name="programs_heading" value="{{ old('programs_heading', $home->programs_heading) }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="news_heading" class="form-label">Judul Berita</label>
                            <input type="text" id="news_heading" name="news_heading" value="{{ old('news_heading', $home->news_heading) }}" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="copyright_text" class="form-label">Teks Hak Cipta Footer</label>
                        <input type="text" id="copyright_text" name="copyright_text" value="{{ old('copyright_text', $home->copyright_text) }}" class="form-control @error('copyright_text') is-invalid @enderror">
                        @error('copyright_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="callout callout-info">
                <h5>Konten Halaman Depan</h5>
                <p class="mb-2">Kontak footer diambil dari Profil Sekolah.</p>
                <a href="{{ route('school-profile.edit') }}" class="btn btn-sm btn-outline-primary mb-3">Ubah Profil Sekolah</a>
                <p class="mb-0">Kelola daftar konten melalui menu di samping: Akses Cepat, Program Keahlian, Berita Depan, dan Tautan &amp; Sosial.</p>
            </div>
        </div>
    </div>
</form>
@endsection
