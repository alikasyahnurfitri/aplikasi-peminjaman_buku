@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Data Peminjaman</h3>
            <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary btn-sm">Tambah Pinjaman</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjamans as $p)
                    <tr>
                        <td>{{ $p->buku->judul }}</td>
                        <td>{{ $p->nama_peminjam }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td><span class="badge badge-info">{{ $p->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection