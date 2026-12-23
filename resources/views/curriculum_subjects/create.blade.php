@extends('layouts.adminlte')

@section('title', 'Tambah Mapping Mata Pelajaran')
@section('page_heading', 'Tambah Mapping Mata Pelajaran')

@section('content')
<form method="POST" action="{{ route('curriculum-subjects.store') }}">
    @csrf
    @include('curriculum_subjects._form')
</form>
@endsection
