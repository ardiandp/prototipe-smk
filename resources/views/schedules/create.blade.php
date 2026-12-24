@extends('layouts.adminlte')

@section('title', 'Tambah Jadwal Mingguan')
@section('page_heading', 'Tambah Jadwal Mingguan')

@section('content')
<div class="row">
    <div class="col-lg-10">
        <form method="POST" action="{{ route('schedules.store') }}">
            @csrf
            @include('schedules._form')
        </form>
    </div>
</div>
@endsection
