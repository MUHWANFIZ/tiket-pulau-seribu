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
        Schema::create('jadwal_keberangkatan', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_pulau')->constrained('pulau', 'id_pulau')->restrictOnDelete();
            $table->foreignId('id_kapal')->constrained('kapal', 'id_kapal')->restrictOnDelete();
            $table->date('tanggal_berangkat');
            $table->time('jam_berangkat');
            $table->decimal('harga_tiket', 12, 2);
            $table->unsignedInteger('sisa_kuota');
            $table->enum('status_jadwal', ['tersedia', 'penuh', 'berangkat', 'batal'])->default('tersedia');
            $table->timestamps();

            $table->index(['tanggal_berangkat', 'status_jadwal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_keberangkatan');
    }
};
