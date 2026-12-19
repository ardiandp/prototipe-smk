@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4>Dashboard Portal Siswa/Orang Tua</h4>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Selamat datang di portal SIM-SMK. Berikut adalah informasi mengenai siswa yang terdaftar di sekolah.
                    </p>
                    
                    <div class="mt-4">
                        <a href="{{ route('portal.students') }}" class="btn btn-primary">
                            <i class="fas fa-users me-2"></i>Lihat Daftar Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection