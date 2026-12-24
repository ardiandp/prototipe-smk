@extends('layouts.adminlte')

@section('title', 'Tambah Konfigurasi Jadwal')
@section('page_heading', 'Tambah Konfigurasi Jadwal')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <form method="POST" action="{{ route('schedule-configs.store') }}">
            @csrf
            @include('schedule_configs._form')
        </form>
    </div>
</div>
@endsection
