@extends('layouts.adminlte')

@section('title', 'AdminLTE Base Layout Test')
@section('page_heading', 'AdminLTE Base Layout Test')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">AdminLTE Base Layout Test</h3>
            </div>
            <div class="card-body">
                <p>Halaman ini menggunakan layout AdminLTE yang sudah tersedia.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <livewire:prototype-status />
    </div>
</div>
@endsection
