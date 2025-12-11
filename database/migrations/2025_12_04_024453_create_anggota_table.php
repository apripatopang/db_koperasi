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
        Schema::create('anggota', function (Blueprint $table) {
            // primary key pakai no_anggota (bukan id auto)
            $table->string('no_anggota', 10)->primary();
            $table->string('nama_anggota', 100);
            $table->string('alamat_anggota', 200)->nullable();
            $table->string('no_hp_anggota', 20)->nullable();
            $table->timestamps(); // kolom created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
