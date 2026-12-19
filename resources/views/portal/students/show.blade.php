@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-user me-2"></i> Detail Siswa: {{ $student->full_name }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>NIS:</strong> {{ $student->nis }}</p>
                            <p><strong>NISN:</strong> {{ $student->nisn ?? '-' }}</p>
                            <p><strong>Jenis Kelamin:</strong> {{ ucfirst($student->gender) }}</p>
                            <p><strong>Tempat Lahir:</strong> {{ $student->birth_place }}</p>
                            <p><strong>Tanggal Lahir:</strong> {{ $student->birth_date ?? 'Tidak diketahui' }}</p>
                            <p><strong>Alamat:</strong> {{ $student->address }}</p>
                            <p><strong>Telepon:</strong> {{ $student->phone ?? 'Tidak ada' }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Tahun Masuk:</strong> {{ $student->admission_year }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Guardian Utama:</strong></p>
                            @foreach ($student->guardians as $guardian)
                                @if ($guardian->pivot->is_primary)
                                    <p>{{ $guardian->full_name }} {{ $guardian->pivot->relationship }}</p>
                                @endif
                            @endforeach
                            @if (null === $student->primaryGuardian)
                                <p>Tidak ada guardian primer</p>
                            @endif
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5>Informasi Guardian</h5>
                    <p>Siswa memiliki {{ count($student->guardians) }} guardian terdaftar.</p>
                    
                    <div class="list-group">
                        @foreach ($student->guardians as $guardian)
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $guardian->full_name }}</h5>
                                <small>{{ $guardian->phone }}</small>
                            </div>
                            <p class="mb-1">{{ $guardian->relationship }}</p>
                            <small>Primary: {{ $guardian->pivot->is_primary ? 'Ya' : 'Tidak' }}</small>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection