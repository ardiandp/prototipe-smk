@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-percent me-2"></i> Detail Komponen: {{ $component->name }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Nama</dt>
                        <dd class="col-sm-9">{{ $component->name }}</dd>
                        
                        <dt class="col-sm-3">Penugasan</dt>
                        <dd class="col-sm-9">{{ $component->assignment->title }}</dd>
                        
                        <dt class="col-sm-3">Bobot</dt>
                        <dd class="col-sm-9">{{ $component->weight }}%</dd>
                        
                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $component->description ?? 'Tidak ada deskripsi' }}</dd>
                        
                        <dt class="col-sm-3">Skor Minimal</dt>
                        <dd class="col-sm-9">{{ $component->score_range_min }}</dd>
                        
                        <dt class="col-sm-3">Skor Maksimal</dt>
                        <dd class="col-sm-9">{{ $component->score_range_max }}</dd>
                        
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $component->status == 'active' ? 'success' : ($component->status == 'pending' ? 'warning' : ($component->status == 'submitted' ? 'info' : 'primary')) }}">
                                {{ ucfirst($component->status) }}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $component->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                    
                    <hr>
                    
                    <h5>Mahasiswa ({{ $component->grades->count }})</h5>
                    @if($component->grades->isNotEmpty())
                    <div class="list-group">
                        @foreach ($component->grades as $grade)
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $grade->student->full_name }}</h5>
                                <small>{{ $grade->status }}</small>
                            </div>
                            <small>Skor: {{ $grade->score }}</small>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <p>Belumnya ada nilai</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection