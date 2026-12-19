@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-industry me-2"></i> Detail Unit TEFA: {{ $tefaUnit->name }}</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Kode</dt>
                        <dd class="col-sm-9">{{ $tefaUnit->code }}</dd>
                        
                        <dt class="col-sm-3">Nama</dt>
                        <dd class="col-sm-9">{{ $tefaUnit->name }}</dd>
                        
                        <dt class="col-sm-3">Kompetensi</dt>
                        <dd class="col-sm-9">
                            @if ($tefaUnit->competency)
                                {{ $tefaUnit->competency->name }}
                            @else
                                Tidak diketahui
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Kapasitas</dt>
                        <dd class="col-sm-9">{{ $tefaUnit->capacity }}</dd>
                        
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-{{ $tefaUnit->status === 'active' ? 'success' : ($tefaUnit->status === 'inactive' ? 'danger' : 'warning') }}">
                                {{ ucfirst($tefaUnit->status) }}
                            </span>
                        </dd>
                        
                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $tefaUnit->description ?? 'Tidak ada deskripsi' }}</dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $tefaUnit->created_at->format('d F Y H:i') }}</dd>
                    </dl>
                    
                    <hr>
                    
                    <h5>Produk</h5>
                    <p>Total produk: {{ count($tefaUnit->products) }}</p>
                    
                    <h5>Tugas TEFA</h5>
                    <p>Total tugas: {{ count($tefaUnit->tefaTasks) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection