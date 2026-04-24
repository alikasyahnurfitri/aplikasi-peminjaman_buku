@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 font-weight-bold text-primary">Input Peminjaman Buku</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.peminjaman.store') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label>Pilih Anggota</label>
                    <select name="anggota_id" class="form-control" required>
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($anggotas as $a)
                            <option value="{{ $a->id }}">{{ $a->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Pilih Buku</label>
                    <select name="buku_id" class="form-control" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($bukus as $b)
                            <option value="{{ $b->id }}">{{ $b->judul }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <button type="submit" class="btn btn-primary px-4">Simpan Transaksi</button>
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection