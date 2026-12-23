@extends('layouts.adminlte')

@section('title', 'Tambah Mata Pelajaran')
@section('page_heading', 'Tambah Mata Pelajaran')

@section('content')
<form method="POST" action="{{ route('subjects.store') }}">
    @csrf
    @include('subjects._form')
</form>
@endsection
