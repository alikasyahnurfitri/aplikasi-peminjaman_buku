@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold">Data Anggota Perpustakaan</h2>
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-user-plus mr-2"></i> Tambah Anggota
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover m-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 pl-4">No</th>
                            <th class="border-0">Nama Lengkap</th>
                            <th class="border-0">Alamat</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $index => $anggota)
                        <tr>
                            <td class="pl-4 text-muted">{{ $index + 1 }}</td>
                            <td><strong>{{ $anggota->nama }}</strong></td>
                            <td>{{ $anggota->alamat }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('admin.anggota.edit', $anggota->id) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.anggota.destroy', $anggota->id) }}" method="POST" onsubmit="return confirm('Hapus anggota ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Data anggota masih kosong.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection