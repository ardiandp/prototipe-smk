@extends('layouts.adminlte')

@section('title', 'Tambah Kompetensi Keahlian')
@section('page_heading', 'Tambah Kompetensi Keahlian')

@section('content')
<form method="POST" action="{{ route('competencies.store') }}">
    @csrf
    @include('competencies._form')
</form>
@endsection
