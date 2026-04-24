@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="font-weight-bold mb-4">Tambah Buku Baru</h2>

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <form action="{{ route('admin.buku.store') }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label>Judul Buku</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="form-group mb-3">
    <label>Penulis / Pengarang</label>
    <input type="text" name="penulis" class="form-control" required>
</div>
            <div class="form-group mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Buku</button>
            <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection