<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DendaController extends Controller
{
    public function index()
    {
        // Ambil data peminjaman yang belum kembali untuk dicek dendanya
        $peminjamans = Peminjaman::with(['buku', 'anggota'])
            ->where('status', 'dipinjam')
            ->get();

        // Hitung denda secara dinamis (misal: Rp 1.000 per hari keterlambatan)
        foreach ($peminjamans as $p) {
            $tgl_kembali = Carbon::parse($p->tanggal_kembali);
            if (Carbon::now() > $tgl_kembali) {
                $hari_terlambat = Carbon::now()->diffInDays($tgl_kembali);
                $p->denda_akumulasi = $hari_terlambat * 1000;
            } else {
                $p->denda_akumulasi = 0;
            }
        }

        return view('admin.denda.index', compact('peminjamans'));
    }
}