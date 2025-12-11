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
        Schema::create('transaksi_penjamin', function (Blueprint $table) {
            $table->id(); // id internal
            $table->unsignedBigInteger('id_transaksi');
            $table->unsignedBigInteger('id_penjamin');
            $table->tinyInteger('urutan_penjamin'); // 1 atau 2
            $table->timestamps();

            $table->foreign('id_transaksi')
                  ->references('id')
                  ->on('transaksi')
                  ->onDelete('cascade');

            $table->foreign('id_penjamin')
                  ->references('id')
                  ->on('penjamin')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_penjamin');
    }
};
