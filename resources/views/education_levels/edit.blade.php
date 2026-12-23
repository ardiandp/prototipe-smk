@extends('layouts.adminlte')

@section('title', 'Ubah Tingkat Pendidikan')
@section('page_heading', 'Ubah Tingkat Pendidikan')

@section('content')
<form method="POST" action="{{ route('education-levels.update', $educationLevel) }}">
    @csrf
    @method('PUT')
    @include('education_levels._form')
</form>
@endsection
