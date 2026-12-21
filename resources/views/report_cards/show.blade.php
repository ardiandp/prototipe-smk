@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-file-medical me-2"></i> Nilai Raport: {{ $reportCard->student->full_name }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Siswa</dt>
                        <dd class="col-sm-9">{{ $reportCard->student->full_name }}</dd>
                        
                        <dt class="col-sm-3">Kelas</dt>
                        <dd class="col-sm-9">{{ $reportCard->class->name }}</dd>
                        
                        <dt class="col-sm-3">Tahun Akademik</dt>
                        <dd class="col-sm-9">{{ $reportCard->academicYear->name }}</dd>
                        
                        <dt class="col-sm-3">Semester</dt>
                        <dd class="col-sm-9">{{ $reportCard->semester->name }}</dd>
                        
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $reportCard->status == 'published' ? 'success' : 'info' }}">
                                {{ ucfirst($reportCard->status) }}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-3">Diterbitkan</dt>
                        <dd class="col-sm-9">{{ $reportCard->published_at ? $reportCard->published_at->format('d F Y') : 'Belum diterbitkan' }}</dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $reportCard->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                    
                    <hr>
                    
                    <h5>Komponen Assessmen ({{ count($reportCard->grades) }})</h5>
                    @if($reportCard->grades->isNotEmpty())
                    <div class="list-group">
                        @foreach ($reportCard->grades as $grade)
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $grade->assessmentComponent->name }}</h5>
                                <small>{{ $grade->status }} - Skor: {{ $grade->score }}</small>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <p>Belum ada komponen assessmen</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection