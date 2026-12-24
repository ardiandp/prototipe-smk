@extends('layouts.adminlte')

@section('title', 'Ubah Slot Jam Pelajaran')
@section('page_heading', 'Ubah Slot Jam Pelajaran')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('period-slots.update', $periodSlot) }}">
            @csrf
            @method('PUT')
            @include('period_slots._form')
        </form>
    </div>
</div>
@endsection
