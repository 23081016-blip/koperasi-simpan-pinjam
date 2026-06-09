<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjamans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_pinjaman');
            $table->foreignId('anggota_id')->constrained('anggotas', 'id_anggota')->onDelete('cascade');
            $table->decimal('jumlah_pinjaman', 15, 2);
            $table->integer('lama_angsuran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjamans');
    }
};