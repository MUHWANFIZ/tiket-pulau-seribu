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
        Schema::create('detail_penumpang', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_pemesanan')->constrained('pemesanan', 'id_pemesanan')->cascadeOnDelete();
            $table->char('nik', 16);
            $table->string('nama_penumpang', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nomor_kursi', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penumpang');
    }
};
