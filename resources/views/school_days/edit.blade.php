@extends('layouts.adminlte')

@section('title', 'Ubah Hari Sekolah')
@section('page_heading', 'Ubah Hari Sekolah')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('school-days.update', $schoolDay) }}">
            @csrf
            @method('PUT')
            @include('school_days._form')
        </form>
    </div>
</div>
@endsection
