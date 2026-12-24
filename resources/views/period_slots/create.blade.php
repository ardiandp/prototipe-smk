@extends('layouts.adminlte')

@section('title', 'Tambah Slot Jam Pelajaran')
@section('page_heading', 'Tambah Slot Jam Pelajaran')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('period-slots.store') }}">
            @csrf
            @include('period_slots._form')
        </form>
    </div>
</div>
@endsection
