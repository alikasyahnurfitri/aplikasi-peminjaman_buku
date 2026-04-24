<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'buku_id', 
        'anggota_id', 
        'user_id', 
        'tanggal_pinjam', // Pastikan namanya ini
        'tanggal_kembali', 
        'status', 
        'denda'
    ];

    // Berikan foreign key eksplisit agar tidak tertukar
    public function buku() { 
        return $this->belongsTo(Buku::class, 'buku_id'); 
    }

    public function anggota() { 
        return $this->belongsTo(Anggota::class, 'anggota_id'); 
    }

    public function user() { 
        return $this->belongsTo(User::class, 'user_id'); 
    }

    public function scopeSearch($query, $term)
    {
        return $query->whereHas('anggota', function($q) use ($term) {
            $q->where('nama', 'like', "%$term%");
        })->orWhereHas('buku', function($q) use ($term) {
            $q->where('judul', 'like', "%$term%");
        });
    }
}