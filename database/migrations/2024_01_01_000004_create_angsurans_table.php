<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('angsurans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_bayar');
            $table->foreignId('anggota_id')->constrained('anggotas', 'id_anggota')->onDelete('cascade');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->foreignId('pinjaman_id')->constrained('pinjamans')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('angsurans');
    }
};