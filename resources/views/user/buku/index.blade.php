@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold text-primary">
            <i class="fas fa-search mr-2"></i> Cari Koleksi Buku
        </h2>
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        @forelse($bukus as $b)
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; overflow: hidden;">
                {{-- Bagian Gambar --}}
                <div style="height: 250px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                    @if($b->foto)
                        <img src="{{ asset('storage/' . $b->foto) }}" class="w-full h-full object-cover" alt="{{ $b->judul }}">
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-book fa-3x mb-2" style="opacity: 0.3;"></i>
                            <p class="small mb-0">No Cover</p>
                        </div>
                    @endif
                </div>

                {{-- Bagian Info --}}
                <div class="card-body">
                    <h6 class="font-weight-bold text-dark mb-1 text-truncate">{{ $b->judul }}</h6>
                    <p class="text-muted small mb-3">Oleh: {{ $b->penulis }}</p>
                    
                    {{-- Tombol Detail --}}
                    <a href="{{ route('user.buku.show', $b->id) }}" class="btn btn-primary btn-block btn-sm shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-info-circle mr-1"></i> Detail & Pinjam
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="fas fa-book-open fa-3x mb-3" style="opacity: 0.2;"></i>
            <p>Maaf, koleksi buku belum tersedia.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection