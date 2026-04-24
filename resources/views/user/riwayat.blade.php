@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold">📜 Pinjaman Saya</h2>
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover m-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 pl-4">Buku</th>
                            <th class="border-0">Tanggal Pinjam</th>
                            <th class="border-0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayats as $r)
                        <tr>
                            <td class="pl-4">
                                <strong>{{ $r->buku->judul ?? 'Buku dihapus' }}</strong>
                            </td>
                            <td>{{ $r->created_at->format('d M Y') }}</td>
                            <td>
                                @if($r->status == 'pinjam')
                                    <span class="badge badge-warning">Sedang Dipinjam</span>
                                @else
                                    <span class="badge badge-success">Sudah Kembali</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">Kamu belum meminjam buku apa pun.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection