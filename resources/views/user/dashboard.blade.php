@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Halo, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-gray-600 mb-6">Selamat datang di perpustakaan digital kami.</p>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <h4 class="text-blue-800 font-semibold">Total Pinjaman</h4>
                    <p class="text-3xl font-bold">{{ $total_pinjam }}</p>
                </div>
            </div>

            <h3 class="text-xl font-semibold mb-4 text-gray-700">Buku Terbaru</h3>
            
            {{-- Grid untuk 4 Gambar --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @forelse($bukus as $b)
                <div class="bg-white border rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                    {{-- Container Gambar --}}
                    <div class="relative h-64 bg-gray-200 flex items-center justify-center">
                        @if($b->foto)
                            <img src="{{ asset('storage/' . $b->foto) }}" 
                                 alt="{{ $b->judul }}" 
                                 class="w-full h-full object-cover">
                        @else
                            {{-- Ikon jika gambar tidak ada --}}
                            <div class="text-center text-gray-400">
                                <i class="fas fa-book-open text-4xl mb-2"></i>
                                <p class="text-xs">Tidak ada cover</p>
                            </div>
                        @endif
                    </div>

                    {{-- Detail Buku --}}
                    <div class="p-4">
                        <h5 class="font-bold text-gray-800 truncate mb-1" title="{{ $b->judul }}">
                            {{ $b->judul }}
                        </h5>
                        <p class="text-sm text-gray-500 italic">{{ $b->penulis }}</p>
                        
                        <button class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-4 rounded transition">
                            Detail Buku
                        </button>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-20 bg-gray-50 rounded-xl border-2 border-dashed">
                    <p class="text-gray-400 font-medium">Belum ada koleksi buku yang tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection