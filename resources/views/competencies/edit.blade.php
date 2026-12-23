@extends('layouts.adminlte')

@section('title', 'Ubah Kompetensi Keahlian')
@section('page_heading', 'Ubah Kompetensi Keahlian')

@section('content')
<form method="POST" action="{{ route('competencies.update', $competency) }}">
    @csrf
    @method('PUT')
    @include('competencies._form')
</form>
@endsection
