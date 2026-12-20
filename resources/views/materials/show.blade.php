@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-box me-2"></i> Detail Bahan: {{ $material->name }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Kode</dt>
                        <dd class="col-sm-9">{{ $material->code }}</dd>
                        
                        <dt class="col-sm-3">Nama</dt>
                        <dd class="col-sm-9">{{ $material->name }}</dd>
                        
                        <dt class="col-sm-3">Satuan</dt>
                        <dd class="col-sm-9">{{ $material->unit }}</dd>
                        
                        <dt class="col-sm-3">Stok Saat Ini</dt>
                        <dd class="col-sm-9">{{ $material->current_stock }}</dd>
                        
                        <dt class="col-sm-3">Stok Minimum</dt>
                        <dd class="col-sm-9">{{ $material->minimum_stock }}</dd>
                        
                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $material->description ?? 'Tidak ada deskripsi' }}</dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $material->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                    
                    <hr>
                    
                    <h5>Lampiran ({{ count($material->attachments) }})</h5>
                    @if($material->attachments->isNotEmpty())
                    <div class="list-group">
                        @foreach ($material->attachments as $attachment)
                        <a href="{{ $attachment->file_path }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $attachment->filename }}</h5>
                                <small>{{ $attachment->description ?: 'Tidak ada deskripsi' }}</small>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <p>Tidak ada lampiran</p>
                    @endif
                    
                    <hr>
                    
                    <h5>Riwayat Circulation ({{ count($material->circulationItems) }})</h5>
                    @if($material->circulationItems->isNotEmpty())
                    <div class="list-group">
                        @foreach ($material->circulationItems as $circulation)
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $circulation->type }}-{{ $circulation->status }}</h5>
                                <small>{{ $circulation->borrowed_at ? $circulation->borrowed_at->format('d F Y') : 'N/A' }}</small>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <p>Tidak ada riwayat circulation</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection