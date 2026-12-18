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
    Schema::create('buku', function (Blueprint $table) {
        $table->string('kd_buku', 10)->primary();
        $table->string('judul_buku', 150);
        $table->year('tahun_terbit');
        $table->string('kd_kategori', 10);
        $table->timestamps();

        $table->foreign('kd_kategori')
              ->references('kd_kategori')
              ->on('kategori')
              ->onDelete('cascade');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
