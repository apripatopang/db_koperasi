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
        Schema::create('rincian_transaksi', function (Blueprint $table) {
            $table->id(); // id_rincian
            $table->unsignedBigInteger('id_transaksi'); // FK ke transaksi
            $table->tinyInteger('no_urut');             // 1, 2, 3
            $table->decimal('jumlah', 15, 2);
            $table->string('metode', 20);               // Tunai / Transfer
            $table->string('sumber_dana', 100)->nullable();
            $table->timestamps();

            $table->foreign('id_transaksi')
                  ->references('id')
                  ->on('transaksi')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rincian_transaksi');
    }
};
