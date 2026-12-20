@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-file-meh me-2"></i> Detail Penugasan: {{ $assignment->title }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Judul</dt>
                        <dd class="col-sm-9">{{ $assignment->title }}</dd>
                        
                        <dt class="col-sm-3">Kelas</dt>
                        <dd class="col-sm-9">{{ $assignment->class->name }}</dd>
                        
                        <dt class="col-sm-3">Buka</dt>
                        <dd class="col-sm-9">{{ $assignment->open_at->format('d F Y') }}</dd>
                        
                        <dt class="col-sm-3">Batas Waktu</dt>
                        <dd class="col-sm-9">{{ $assignment->deadline->format('d F Y') }}</dd>
                        
                        <dt class="col-sm-3">Nilai Maksimal</dt>
                        <dd class="col-sm-9">{{ $assignment->max_score }}</dd>
                        
                        <dt class="col-sm-3">Tipe</dt>
                        <dd class="col-sm-9">{{ $assignment->submission_type }}</dd>
                        
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $assignment->status == 'published' ? 'success' : 'info' }}">
                                {{ ucfirst($assignment->status) }}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-3">Pengumpulan</dt>
                        <dd class="col-sm-9">{{ $assignment->submissions->count }} pengumpulan</dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $assignment->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                    
                    <hr>
                    
                    <h5>Pengumpulan ({{ count($assignment->submissions) }})</h5>
                    @if($assignment->submissions->isNotEmpty())
                    <div class="list-group">
                        @foreach ($assignment->submissions as $submission)
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $submission->student->full_name }}</h5>
                                <small>{{ $submission->submitted_at ? $submission->submitted_at->format('d F Y') : 'N/A' }}</small>
                            </div>
                            <p class="mb-1">{{ substr($submission->file_path ?? 'Tidak ada file', 0, 50) }}</p>
                            <small>Skor: {{ $submission->score }}/{{ $assignment->max_score }}</small>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <p>Belum ada pengumpulan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection