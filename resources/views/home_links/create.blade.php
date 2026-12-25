@extends('layouts.adminlte')

@section('title', 'Tambah Tautan')
@section('page_heading', 'Tambah Tautan Halaman Depan')

@section('content')
<form method="POST" action="{{ route('home-links.store') }}">
    @csrf
    @include('home_links._form', ['link' => null])
</form>
@endsection
