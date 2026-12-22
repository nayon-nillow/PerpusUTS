@extends('master.master2')

@section('judul', 'AKB')

@section('content')

<!-- Konten Dashboard -->
<h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

<div class="row">
    <!-- 1. Card Peminjaman Buku -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <a class="btn btn-primary btn-sm w-75" href="/peminjaman">Peminjaman</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Card Pengembalian Buku -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <a class="btn btn-success btn-sm w-75" href="/pengembalian">Pengembalian</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-undo fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Card Jumlah Buku -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Jumlah Buku</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jmlbuku }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Card Jumlah Anggota -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Jumlah Anggota</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jmlmhs }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- 5. Card Info Daftar Peminjaman -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <a class="btn btn-success btn-sm w-75" href="/peminjaman/data">Info Daftar Peminjaman Buku</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-info-circle fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection