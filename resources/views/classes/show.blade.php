@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-tags me-2"></i> Detail Kelas: {{ $class->name }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Nama</dt>
                        <dd class="col-sm-9">{{ $class->name }}</dd>
                        
                        <dt class="col-sm-3">Kompetensi</dt>
                        <dd class="col-sm-9">
                            @if ($class->competency)
                                {{ $class->competency->name }}
                            @else
                                Tidak diketahui
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Tingkat Pendidikan</dt>
                        <dd class="col-sm-9">
                            @if ($class->educationLevel)
                                {{ $class->educationLevel->name }}
                            @else
                                Tidak diketahui
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Kapasitas</dt>
                        <dd class="col-sm-9">{{ $class->capacity }}</dd>
                        
                        <dt class="col-sm-3">Siswa Terdaftar</dt>
                        <dd class="col-sm-9">{{ $class->students->count }}</dd>
                        
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $class->status ? 'success' : 'danger' }}">
                                {{ $class->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $class->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection