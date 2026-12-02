@extends('layouts.adminlte')

@section('title', 'Ubah Permission')
@section('page_heading', 'Ubah Permission')

@section('content')
<form method="POST" action="{{ route('permissions.update', $permission) }}">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Permission</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Permission</label>
                <input type="text" id="name" name="name" value="{{ old('name', $permission->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="module" class="form-label">Modul</label>
                <input type="text" id="module" name="module" value="{{ old('module', $permission->module) }}" class="form-control @error('module') is-invalid @enderror" required>
                @error('module') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $permission->description) }}</textarea>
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
