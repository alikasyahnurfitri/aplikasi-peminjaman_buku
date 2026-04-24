<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Anggota; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $bukus = Buku::latest()->take(4)->get();
        // Cari anggota berdasarkan user_id yang sedang login
        $anggota = Anggota::where('user_id', Auth::id())->first();
        $total_pinjam = $anggota ? Peminjaman::where('anggota_id', $anggota->id)->count() : 0;

        return view('user.dashboard', compact('bukus', 'total_pinjam'));
    }

    public function buku()
    {
        $bukus = Buku::all();
        return view('user.buku.index', compact('bukus'));
    }

    public function riwayat()
    {
        $anggota = Anggota::where('user_id', Auth::id())->first();
        
        // Ambil riwayat hanya jika data anggota ditemukan
        $riwayats = $anggota 
            ? Peminjaman::with('buku')->where('anggota_id', $anggota->id)->latest()->get()
            : collect();
                
        return view('user.riwayat', compact('riwayats'));
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('user.buku.show', compact('buku'));
    }

    public function pinjam(Request $request, $id)
    {
        // Cari data anggota berdasarkan user yang login
        $anggota = Anggota::where('user_id', Auth::id())->first();

        // VALIDASI: Jika user belum terdaftar di tabel anggota
        if (!$anggota) {
            return redirect()->back()->with('error', 'Gagal! Akun Anda belum terdaftar sebagai Anggota Perpustakaan.');
        }

        // Proses Simpan
        Peminjaman::create([
            'user_id'        => Auth::id(), 
            'anggota_id'     => $anggota->id, 
            'buku_id'        => $id,
            'tanggal_pinjam' => now(),
            'status'         => 'pinjam'
        ]);

        return redirect()->route('user.riwayat')->with('success', 'Buku berhasil dipinjam!');
    }
}