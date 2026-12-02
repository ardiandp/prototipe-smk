@extends('layouts.adminlte')

@section('title', 'Ubah Pengguna')
@section('page_heading', 'Ubah Pengguna')

@section('content')
<form method="POST" action="{{ route('users.update', $user) }}">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Pengguna</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="active" class="form-label">Status Akun</label>
                        <select id="active" name="active" class="form-select @error('active') is-invalid @enderror" required>
                            <option value="1" @selected((string) old('active', (int) $user->active) === '1')>Aktif</option>
                            <option value="0" @selected((string) old('active', (int) $user->active) === '0')>Nonaktif</option>
                        </select>
                        @error('active') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Role</h3>
                </div>
                <div class="card-body">
                    @forelse ($roles as $role)
                        <div class="form-check mb-2">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="role-{{ $role->id }}"
                                name="roles[]"
                                value="{{ $role->id }}"
                                @checked(in_array($role->id, old('roles', $user->roles->pluck('id')->all())))
                            >
                            <label class="form-check-label" for="role-{{ $role->id }}">
                                {{ $role->name }}
                                @if ($role->description)
                                    <span class="text-muted small">— {{ $role->description }}</span>
                                @endif
                            </label>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada role. Jalankan seeder RBAC terlebih dahulu.</p>
                    @endforelse
                    @error('roles') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                </div>
                <div class="card-footer d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
