<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    // Tambahkan ini agar data bisa disimpan ke database
    protected $fillable = [
        'kode_anggota', 
        'nama', 
        'email', 
        'nomor_telepon', 
        'jenis_kelamin', 
        'alamat'
    ];
}