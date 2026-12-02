@extends('layouts.adminlte')

@section('title', 'Atur Role')
@section('page_heading', 'Atur Role')

@section('content')
<form method="POST" action="{{ route('roles.update', $role) }}">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Identitas Role</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Role</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $role->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <p class="text-muted small mb-0">Slug mengikuti nama role saat disimpan.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Permission</h3>
                </div>
                <div class="card-body">
                    @forelse ($permissions as $module => $modulePermissions)
                        <div class="mb-3">
                            <h6 class="text-uppercase text-muted small">{{ $module ?: 'lainnya' }}</h6>
                            <div class="row">
                                @foreach ($modulePermissions as $permission)
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input
                                                type="checkbox"
                                                class="form-check-input"
                                                id="permission-{{ $permission->id }}"
                                                name="permissions[]"
                                                value="{{ $permission->id }}"
                                                @checked(in_array($permission->id, old('permissions', $role->permissions->pluck('id')->all())))
                                            >
                                            <label class="form-check-label" for="permission-{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada permission.</p>
                    @endforelse
                </div>
                <div class="card-footer d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
