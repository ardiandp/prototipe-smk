@extends('layouts.adminlte')

@section('title', 'Jurnal Pengajaran')
@section('page_heading', 'Jurnal Pengajaran')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-file-alt me-2"></i> Jurnal Pengajaran</h4>
                    <a href="{{ route('teaching_journals.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i>Catat Jurnal
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Penugasan</th>
                                    <parameter name="teacher">Guru