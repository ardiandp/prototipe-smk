@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-tags me-2"></i> Detail Curriculum: {{ $curriculum->name }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Nama</dt>
                        <dd class="col-sm-9">{{ $curriculum->name }}</dd>
                        
                        <dt class="col-sm-3">Tahun Akademik</dt>
                        <dd class="col-sm-9">
                            @if ($curriculum->academicYear)
                                {{ $curriculum->academicYear->name }}
                            @else
                                Tidak diketahui
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $curriculum->status === 'active' ? 'success' : ($curriculum->status === 'draft' ? 'warning' : 'danger') }}">
                                {{ ucfirst($curriculum->status) }}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-3">Mata Pelajaran</dt>
                        <dd class="col-sm-9">
                            @foreach ($curriculum->curriculumSubjects as $cs)
                                <p>{{ $cs->subject->name }} - {{ $cs->weekly_hours }} jam/minggu</p>
                                @if ($cs->competency)
                                    <small>Kompetensi: {{ $cs->competency->name }}</small>
                                @endif
                            @endforeach
                        </dd>
                        
                        <dt class="col-sm-3">Education Level</dt>
                        <dd class="col-sm-9">
                            @foreach ($curriculum->curriculumSubjects as $cs)
                                <p>{{ $cs->educationLevel->name }}</p>
                            @endforeach
                        </dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $curriculum->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection