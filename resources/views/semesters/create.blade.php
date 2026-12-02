@extends('layouts.adminlte')

@section('title', 'Tambah Semester')
@section('page_heading', 'Tambah Semester')

@section('content')
<form method="POST" action="{{ route('semesters.store') }}">
    @csrf
    @include('semesters._form')
</form>
@endsection
