@extends('layouts.adminlte')

@section('title', 'Ubah Program Keahlian')
@section('page_heading', 'Ubah Program Keahlian')

@section('content')
<form method="POST" action="{{ route('home-programs.update', $homeProgram) }}">
    @csrf
    @method('PUT')
    @include('home_programs._form', ['program' => $homeProgram])
</form>
@endsection
