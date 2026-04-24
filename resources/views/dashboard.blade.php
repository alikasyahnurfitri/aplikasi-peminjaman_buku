@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="font-weight-bold">Dashboard Overview</h2>
        <p class="text-muted">Selamat datang kembali, <span class="text-primary font-weight-bold">{{ Auth::user()->name }}</span></p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-bottom: 5px solid #4e73df !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted font-weight-bold">TOTAL KOLEKSI</small>
                        <h1 class="display-4 font-weight-bold m-0">{{ \App\Models\Buku::count() }}</h1>
                    </div>
                    <div class="bg-light rounded-circle p-3">
                        <i class="fas fa-book fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-bottom: 5px solid #1cc88a !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted font-weight-bold">DIPINJAM</small>
                        <h1 class="display-4 font-weight-bold m-0">{{ \App\Models\Peminjaman::where('status', 'dipinjam')->count() }}</h1>
                    </div>
                    <div class="bg-light rounded-circle p-3">
                        <i class="fas fa-arrow-right fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-bottom: 5px solid #f6c23e !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted font-weight-bold">KATEGORI</small>
                        <h1 class="display-4 font-weight-bold m-0">5</h1>
                    </div>
                    <div class="bg-light rounded-circle p-3">
                        <i class="fas fa-list fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm text-white p-5" style="border-radius: 20px; background: linear-gradient(45deg, #4e73df, #224abe);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <span class="badge badge-light mb-3">AKSES CEPAT ADMIN</span>
                        <h1 class="font-weight-bold mb-4">Kelola Inventaris Buku & Transaksi Peminjaman</h1>
                        <a href="{{ route('admin.buku.index') }}" class="btn btn-light btn-lg px-4 mr-2">Lihat Buku</a>
                        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-outline-light btn-lg px-4">Pinjam Buku</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection