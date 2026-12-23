@extends('layouts.adminlte')

@section('title', 'Tambah Tingkat Pendidikan')
@section('page_heading', 'Tambah Tingkat Pendidikan')

@section('content')
<form method="POST" action="{{ route('education-levels.store') }}">
    @csrf
    @include('education_levels._form')
</form>
@endsection
