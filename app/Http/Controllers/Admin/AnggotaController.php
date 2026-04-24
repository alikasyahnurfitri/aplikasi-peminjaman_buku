<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::latest()->get();
        return view('admin.anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:anggotas',
            'nomor_telepon' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ]);

        // Membuat Kode Anggota Otomatis
        $lastAnggota = Anggota::latest()->first();
        $number = $lastAnggota ? (int)substr($lastAnggota->kode_anggota, 3) + 1 : 1;
        $kode = 'AGP' . str_pad($number, 3, '0', STR_PAD_LEFT);

        Anggota::create([
            'kode_anggota' => $kode,
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }
}