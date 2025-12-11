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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id(); // id_transaksi
            $table->date('tanggal_transaksi');
            
            // relasi ke anggota (no_anggota)
            $table->string('no_anggota', 10);
            $table->foreign('no_anggota')
                  ->references('no_anggota')
                  ->on('anggota')
                  ->onDelete('cascade');

            // relasi ke jenis_transaksi
            $table->string('kode_jenis', 10);
            $table->foreign('kode_jenis')
                  ->references('kode_jenis')
                  ->on('jenis_transaksi')
                  ->onDelete('restrict');

            // relasi ke petugas
            $table->unsignedBigInteger('id_petugas');
            $table->foreign('id_petugas')
                  ->references('id')
                  ->on('petugas')
                  ->onDelete('restrict');

            $table->text('catatan_tambahan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
