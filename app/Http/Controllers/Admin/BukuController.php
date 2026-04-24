<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('admin.buku.index', compact('bukus'));
    }

    // TAMBAHKAN FUNGSI INI
    public function create()
    {
        return view('admin.buku.create');
    }

    // TAMBAHKAN JUGA FUNGSI UNTUK SIMPAN DATA
    public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'penulis' => 'required', // Pastikan ini 'penulis' sesuai kolom database
        'stok' => 'required|numeric',
    ]);

    // Kita petakan agar data masuk ke kolom yang benar
    Buku::create([
        'judul' => $request->judul,
        'penulis' => $request->penulis, 
        'stok' => $request->stok,
    ]);

    return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan!');

        Buku::create($request->all());

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }
}