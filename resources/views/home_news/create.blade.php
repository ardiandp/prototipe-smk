@extends('layouts.adminlte')

@section('title', 'Tambah Berita')
@section('page_heading', 'Tambah Berita Halaman Depan')

@section('content')
<form method="POST" action="{{ route('home-news.store') }}">
    @csrf
    @include('home_news._form', ['news' => null])
</form>
@endsection
