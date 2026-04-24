<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role'     => 'Admin', 
        ]);

        // 2. Buat Akun Siswa (Alika)
        $userSiswa = User::create([
            'name'     => 'Alika',
            'email'    => 'alika@gmail.com',
            'password' => Hash::make('password123'),
            'role'     => 'Siswa',
        ]);

        // 3. Buat Data Anggota untuk Alika (PENTING)
        Anggota::create([
            'user_id' => $userSiswa->id,
            'nama'    => 'Alika',
            'nim'     => '12345678', // Sesuaikan kolom yang ada di tabel anggotamu
        ]);

        // 4. Buat Data Buku (Agar tidak kosong)
        Buku::create([
            'judul'        => 'Pelangi Hijab',
            'penulis'      => 'Jonathan',
            'deskripsi'    => 'Buku inspiratif tentang perjalanan hidup.',
            'penerbit'     => 'Media Kita',
            'tahun_terbit' => 2023,
            'stok'         => 10,
            'kategori'     => 'Religi'
        ]);
    }
}