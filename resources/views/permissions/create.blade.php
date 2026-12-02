@extends('layouts.adminlte')

@section('title', 'Tambah Permission')
@section('page_heading', 'Tambah Permission')

@section('content')
<form method="POST" action="{{ route('permissions.store') }}">
    @csrf

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Permission</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Permission</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="contoh: view.students" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="module" class="form-label">Modul</label>
                <input type="text" id="module" name="module" value="{{ old('module') }}" class="form-control @error('module') is-invalid @enderror" placeholder="contoh: students" required>
                @error('module') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection
