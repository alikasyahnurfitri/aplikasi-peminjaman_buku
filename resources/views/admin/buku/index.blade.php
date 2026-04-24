@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold">Daftar Koleksi Buku</h2>
        <a href="{{ route('admin.buku.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus mr-2"></i> Tambah Buku Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <table class="table table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 pl-4">No</th>
                        <th class="border-0">Judul</th>
                        <th class="border-0">Pengarang</th>
                        <th class="border-0">Stok</th>
                        <th class="border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $index => $buku)
                    <tr>
                        <td class="pl-4 text-muted">{{ $index + 1 }}</td>
                        <td><strong>{{ $buku->judul }}</strong></td>
                        <td>{{ $buku->pengarang }}</td>
                        <td><span class="badge badge-pill badge-info">{{ $buku->stok }} eks</span></td>
                        <td class="text-center">
                            <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus buku ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada data buku.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection