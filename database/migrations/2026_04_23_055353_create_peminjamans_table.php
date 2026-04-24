<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('buku_id')->constrained()->onDelete('cascade');
        $table->foreignId('anggota_id')->constrained()->onDelete('cascade'); // WAJIB ADA
        $table->foreignId('user_id')->constrained()->onDelete('cascade');    // WAJIB ADA
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali')->nullable();
        $table->string('status')->default('dipinjam');
        $table->integer('denda')->nullable();
        $table->timestamps();
    });

    }

    public function down() {
        Schema::dropIfExists('peminjamans');
    }
};