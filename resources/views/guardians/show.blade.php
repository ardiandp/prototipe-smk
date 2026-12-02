@extends('layouts.adminlte')

@section('title', 'Detail Wali')
@section('page_heading', 'Detail Wali')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">{{ $guardian->full_name }}</h3>
                @can('update.guardians')
                    <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-primary btn-sm">Ubah Data</a>
                @endcan
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Telepon</dt>
                    <dd class="col-sm-9">{{ $guardian->phone ?: '-' }}</dd>

                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $guardian->email ?: '-' }}</dd>

                    <dt class="col-sm-3">Alamat</dt>
                    <dd class="col-sm-9">{{ $guardian->address ?: '-' }}</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">{{ ucfirst($guardian->status) }}</dd>

                    <dt class="col-sm-3">Akun Login</dt>
                    <dd class="col-sm-9">{{ $guardian->user?->email ?? 'Belum terhubung' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Siswa Terhubung</h3>
            </div>
            <div class="card-body">
                @forelse ($guardian->students as $student)
                    <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                        <div>
                            <div class="fw-semibold">{{ $student->full_name }}</div>
                            <div class="small text-muted">{{ $student->nis }} &middot; {{ $student->pivot->relationship }}</div>
                        </div>
                        @if ($student->pivot->is_primary)
                            <span class="badge text-bg-primary">Utama</span>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum terhubung dengan siswa.</p>
                @endforelse
            </div>
            @can('delete.guardians')
                @if ($guardian->students->isEmpty())
                    <div class="card-footer">
                        <form method="POST" action="{{ route('guardians.destroy', $guardian) }}" onsubmit="return confirm('Hapus wali ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Wali</button>
                        </form>
                    </div>
                @endif
            @endcan
        </div>
    </div>
</div>
@endsection