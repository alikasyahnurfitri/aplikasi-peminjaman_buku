<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalKategori = Buku::distinct('kategori')->count('kategori');

        return view('dashboard'); 
    }
}