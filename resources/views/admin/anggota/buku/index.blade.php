@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold">📚 Cari Koleksi Buku</h2>
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="row">
        @forelse($bukus as $b)
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; overflow: hidden;">
                <div style="height: 250px; background: #f4f4f4; display: flex; align-items: center; justify-content: center;">
                    @if($b->foto)
                        <img src="{{ asset('storage/' . $b->foto) }}" class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-book fa-3x text-gray-300"></i>
                    @endif
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold mb-1">{{ $b->judul }}</h6>
                    <p class="text-muted small mb-3">{{ $b->penulis }}</p>
                    <a href="{{ route('user.buku.show', $b->id) }}" class="btn btn-primary btn-block btn-sm">Detail Buku</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Tidak ada buku yang ditemukan.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection