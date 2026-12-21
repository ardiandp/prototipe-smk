@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-file-alt me-2"></i> Detail Jurnal Pengajaran: {{ $teachingJournal->workOrder->order_number }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Siswa</dt>
                        <dd class="col-sm-9">{{ $teachingJournal->student->full_name }}</dd>
                        
                        <dt class="col-sm-3">Penugasan Kerja</dt>
                        <dd class="col-sm-9">{{ $teachingJournal->workOrder->order_number }} - {{ $teachingJournal->workOrder->product->name }}</dd>
                        
                        <dt class="col-sm-3">Guru</dt>
                        <dd class="col-sm-9">{{ $teachingJournal->teacher ? $teachingJournal->teacher->full_name : 'Belum ditetapkan' }}</dd>
                        
                        <dt class="col-sm-3">Occurrence Jadwal</dt>
                        <dd class="col-sm-9">{{ $teachingJournal->scheduleOccurrence ? 'Tetap' : 'Tidak ditetapkan' }}</dd>
                        
                        <dt class="col-sm-3">Instruksi</dt>
                        <dd class="col-sm-9">{{ $teachingJournal->instructions }}</dd>
                        
                        <dt class="col-sm-3">Kuantitas Output</dt>
                        <dd class="col-sm-9">{{ $teachingJournal->output_quantity }}</dd>
                        
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $teachingJournal->status == 'completed' ? 'success' : ($teachingJournal->status == 'in_progress' ? 'warning' : ($teachingJournal->status == 'failed' ? 'danger' : 'primary')) }}">
                                {{ ucfirst($teachingJournal->status) }}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $teachingJournal->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection