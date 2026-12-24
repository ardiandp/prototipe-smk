@extends('layouts.adminlte')

@section('title', 'Ubah Jadwal Mingguan')
@section('page_heading', 'Ubah Jadwal Mingguan')

@section('content')
<div class="row">
    <div class="col-lg-10">
        <form method="POST" action="{{ route('schedules.update', $schedule) }}">
            @csrf
            @method('PUT')
            @include('schedules._form')
        </form>
    </div>
</div>
@endsection
