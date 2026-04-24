<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])->latest()->get();
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $bukus = Buku::all();
        $anggotas = Anggota::all();
        return view('admin.peminjaman.create', compact('bukus', 'anggotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'anggota_id' => 'required',
            'tanggal_pinjam' => 'required|date',
        ]);

        Peminjaman::create([
            'buku_id' => $request->buku_id,
            'anggota_id' => $request->anggota_id,
            'user_id' => auth()->id(), // Mengambil ID Admin yang login
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil!');
    }

    public function denda()
    {
        $peminjamans = Peminjaman::whereNotNull('denda')->get();
        return view('admin.denda.index', compact('peminjamans'));
    }
}