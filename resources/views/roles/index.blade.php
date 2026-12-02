@extends('layouts.adminlte')

@section('title', 'Role')
@section('page_heading', 'Role')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Role</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Permission</th>
                    <th>Jumlah Pengguna</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr>
                        <td><span class="badge text-bg-primary">{{ $role->name }}</span></td>
                        <td>{{ $role->description ?: '-' }}</td>
                        <td>{{ $role->permissions_count }}</td>
                        <td>{{ $role->users_count }}</td>
                        <td class="text-end">
                            @can('update.roles')
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">Atur Permission</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada role.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
