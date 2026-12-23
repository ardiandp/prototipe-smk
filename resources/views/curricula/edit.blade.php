@extends('layouts.adminlte')

@section('title', 'Ubah Kurikulum')
@section('page_heading', 'Ubah Kurikulum')

@section('content')
<form method="POST" action="{{ route('curricula.update', $curriculum) }}">
    @csrf
    @method('PUT')
    @include('curricula._form')
</form>
@endsection
