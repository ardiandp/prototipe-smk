@extends('layouts.adminlte')

@section('title', 'Ubah Konfigurasi Jadwal')
@section('page_heading', 'Ubah Konfigurasi Jadwal')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <form method="POST" action="{{ route('schedule-configs.update', $scheduleConfig) }}">
            @csrf
            @method('PUT')
            @include('schedule_configs._form')
        </form>
    </div>
</div>
@endsection
