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
        Schema::create('e_ticket', function (Blueprint $table) {
            $table->id('id_ticket');
            $table->foreignId('id_pemesanan')->unique()->constrained('pemesanan', 'id_pemesanan')->cascadeOnDelete();
            $table->string('kode_qr', 64)->unique();
            $table->enum('status_checkin', ['belum', 'sudah'])->default('belum');
            $table->timestamp('waktu_checkin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_ticket');
    }
};
