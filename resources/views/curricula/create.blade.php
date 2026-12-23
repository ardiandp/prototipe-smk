@extends('layouts.adminlte')

@section('title', 'Tambah Kurikulum')
@section('page_heading', 'Tambah Kurikulum')

@section('content')
<form method="POST" action="{{ route('curricula.store') }}">
    @csrf
    @include('curricula._form')
</form>
@endsection
