@extends('layouts.adminlte')

@section('title', 'Tambah Program Keahlian')
@section('page_heading', 'Tambah Program Keahlian')

@section('content')
<form method="POST" action="{{ route('home-programs.store') }}">
    @csrf
    @include('home_programs._form', ['program' => null])
</form>
@endsection
