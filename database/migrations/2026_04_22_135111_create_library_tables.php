<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // Tabel Data Buku (Untuk fitur CRUD Data Buku oleh Admin)
    Schema::create('buku', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('penulis');
        $table->string('kategori')->nullable(); // Untuk fitur Pencarian Kondisi Tertentu
        $table->integer('stok')->default(0);
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });

    // Tabel Transaksi (Untuk fitur Peminjaman & Pengembalian)
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali')->nullable();
        $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('library_tables');
    }
};
