@extends('layouts.adminlte')

@section('title', 'Tambah Hari Sekolah')
@section('page_heading', 'Tambah Hari Sekolah')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('school-days.store') }}">
            @csrf
            @include('school_days._form')
        </form>
    </div>
</div>
@endsection
