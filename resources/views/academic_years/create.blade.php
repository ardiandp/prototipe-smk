@extends('layouts.adminlte')

@section('title', 'Tambah Tahun Ajaran')
@section('page_heading', 'Tambah Tahun Ajaran')

@section('content')
<form method="POST" action="{{ route('academic-years.store') }}">
    @csrf
    @include('academic_years._form')
</form>
@endsection
