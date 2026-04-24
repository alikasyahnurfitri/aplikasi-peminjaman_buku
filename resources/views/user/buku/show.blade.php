@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('user.buku') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Koleksi
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    @if($buku->foto)
                        <img src="{{ asset('storage/' . $buku->foto) }}" class="img-fluid rounded shadow-sm">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                            <i class="fas fa-book fa-5x text-secondary" style="opacity: 0.3;"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <h2 class="font-weight-bold">{{ $buku->judul }}</h2>
                    <p class="text-primary h5">{{ $buku->penulis }}</p>
                    <hr>
                    <p><strong>Deskripsi:</strong><br>{{ $buku->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Penerbit:</strong></p>
                            <p>{{ $buku->penerbit ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Tahun Terbit:</strong></p>
                            <p>{{ $buku->tahun_terbit ?? '-' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('user.buku.pinjam', $buku->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary shadow-sm btn-lg px-4">
                            <i class="fas fa-paper-plane mr-2"></i> Ajukan Peminjaman
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection