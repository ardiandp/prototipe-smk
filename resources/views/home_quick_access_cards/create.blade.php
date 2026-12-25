@extends('layouts.adminlte')

@section('title', 'Tambah Kartu Akses Cepat')
@section('page_heading', 'Tambah Kartu Akses Cepat')

@section('content')
<form method="POST" action="{{ route('home-quick-access-cards.store') }}">
    @csrf
    @include('home_quick_access_cards._form', ['card' => null])
</form>
@endsection
