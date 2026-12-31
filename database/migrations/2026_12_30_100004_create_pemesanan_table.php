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
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->string('kode_booking', 32)->unique();
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_jadwal')->constrained('jadwal_keberangkatan', 'id_jadwal')->restrictOnDelete();
            $table->unsignedInteger('jumlah_penumpang');
            $table->decimal('total_bayar', 12, 2);
            $table->enum('status_pesanan', ['pending', 'lunas', 'expired', 'batal'])->default('pending');
            $table->timestamp('batas_bayar');
            $table->timestamps();

            $table->index(['status_pesanan', 'batas_bayar']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
