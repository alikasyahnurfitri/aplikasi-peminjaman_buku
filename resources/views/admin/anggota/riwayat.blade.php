@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-6">Buku yang Saya Pinjam</h2>
            
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="p-3">Judul Buku</th>
                        <th class="p-3">Tanggal Pinjam</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $r)
                    <tr class="border-b">
                        <td class="p-3 font-semibold">{{ $r->buku->judul }}</td>
                        <td class="p-3">{{ $r->created_at->format('d M Y') }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs {{ $r->status == 'kembali' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ strtoupper($r->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-10 text-center text-gray-400">Kamu belum meminjam buku apapun.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection