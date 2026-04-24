<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Peminjaman::with(['anggota', 'buku'])->latest()->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }
}