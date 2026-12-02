@extends('layouts.adminlte')

@section('title', 'Permission')
@section('page_heading', 'Permission')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Permission</h3>
        @can('create.permissions')
            <a href="{{ route('permissions.create') }}" class="btn btn-primary btn-sm">Tambah Permission</a>
        @endcan
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Modul</th>
                    <th>Deskripsi</th>
                    <th>Dipakai Role</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($permissions as $permission)
                    <tr>
                        <td><code>{{ $permission->name }}</code></td>
                        <td>{{ $permission->module ?: '-' }}</td>
                        <td>{{ $permission->description ?: '-' }}</td>
                        <td>{{ $permission->roles_count }}</td>
                        <td class="text-end">
                            @can('update.permissions')
                                <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete.permissions')
                                <form method="POST" action="{{ route('permissions.destroy', $permission) }}" class="d-inline" onsubmit="return confirm('Hapus permission ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada permission.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
