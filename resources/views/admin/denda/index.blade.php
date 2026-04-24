@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="font-weight-bold">Informasi Denda Keterlambatan</h2>
        <p class="text-muted">Daftar anggota yang memiliki tunggakan denda berdasarkan tanggal kembali.</p>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <table class="table table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 pl-4">Nama Anggota</th>
                        <th class="border-0">Buku</th>
                        <th class="border-0">Batas Kembali</th>
                        <th class="border-0 text-danger">Total Denda</th>
                        <th class="border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                    <tr>
                        <td class="pl-4"><strong>{{ $p->anggota->nama }}</strong></td>
                        <td>{{ $p->buku->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                        <td class="font-weight-bold text-danger">
                            Rp {{ number_format($p->denda_akumulasi, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-success px-3 shadow-sm">
                                <i class="fas fa-check mr-1"></i> Bayar
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-check-circle fa-3x mb-3 text-success"></i><br>
                            Alhamdulillah, tidak ada denda aktif saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection