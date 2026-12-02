@extends('layouts.adminlte')

@section('title', 'Profil Sekolah')
@section('page_heading', 'Profil Sekolah')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Identitas Sekolah</h3>
                @can('update.school-profile')
                    <a href="{{ route('school-profile.edit') }}" class="btn btn-primary btn-sm">Ubah Profil</a>
                @endcan
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama Sekolah</dt>
                    <dd class="col-sm-8">{{ $profile->name }}</dd>

                    <dt class="col-sm-4">NPSN</dt>
                    <dd class="col-sm-8">{{ $profile->npsn ?: '-' }}</dd>

                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8">{{ $profile->address ?: '-' }}</dd>

                    <dt class="col-sm-4">Telepon</dt>
                    <dd class="col-sm-8">{{ $profile->phone ?: '-' }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $profile->email ?: '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="callout callout-info">
            <h5>Profil tunggal</h5>
            <p class="mb-0">
                Prototipe ini menyimpan satu profil sekolah. Perubahan dipakai pada topbar dan halaman publik aplikasi.
            </p>
        </div>
    </div>
</div>
@endsection
