<?php

namespace App\Console\Commands;

use App\Models\JadwalKeberangkatan;
use App\Models\Pemesanan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CancelExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:cancel-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batalkan pesanan pending yang melewati batas bayar dan kembalikan kuota jadwal';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $expiredIds = Pemesanan::query()
            ->where('status_pesanan', 'pending')
            ->where('batas_bayar', '<', now())
            ->pluck('id_pemesanan');

        $cancelledCount = 0;

        foreach ($expiredIds as $idPemesanan) {
            $wasCancelled = DB::transaction(function () use ($idPemesanan): bool {
                $pemesanan = Pemesanan::query()
                    ->where('id_pemesanan', $idPemesanan)
                    ->lockForUpdate()
                    ->first();

                if (! $pemesanan || $pemesanan->status_pesanan !== 'pending' || ! $pemesanan->batas_bayar->isPast()) {
                    return false;
                }

                $pemesanan->update(['status_pesanan' => 'expired']);

                $pemesanan->pembayaran()
                    ->where('status_bayar', 'pending')
                    ->update(['status_bayar' => 'expire']);

                $jadwal = JadwalKeberangkatan::query()
                    ->where('id_jadwal', $pemesanan->id_jadwal)
                    ->lockForUpdate()
                    ->first();

                if ($jadwal) {
                    $jadwal->sisa_kuota += $pemesanan->jumlah_penumpang;
                    if ($jadwal->status_jadwal === 'penuh' && $jadwal->sisa_kuota > 0) {
                        $jadwal->status_jadwal = 'tersedia';
                    }
                    $jadwal->save();
                }

                return true;
            });

            if ($wasCancelled) {
                $cancelledCount++;
            }
        }

        $this->info("Selesai: {$cancelledCount} pesanan kedaluwarsa dibatalkan.");

        return self::SUCCESS;
    }
}
