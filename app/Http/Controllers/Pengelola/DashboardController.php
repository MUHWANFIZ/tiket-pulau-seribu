<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\JadwalKeberangkatan;
use App\Models\Pemesanan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPendapatan = Pemesanan::query()
            ->where('status_pesanan', 'lunas')
            ->sum('total_bayar');

        $pendapatanHariIni = Pemesanan::query()
            ->where('status_pesanan', 'lunas')
            ->whereDate('updated_at', today())
            ->sum('total_bayar');

        $pendapatanBulanIni = Pemesanan::query()
            ->where('status_pesanan', 'lunas')
            ->whereYear('updated_at', now()->year)
            ->whereMonth('updated_at', now()->month)
            ->sum('total_bayar');

        $totalTransaksiLunas = Pemesanan::query()
            ->where('status_pesanan', 'lunas')
            ->count();

        $okupansiJadwal = JadwalKeberangkatan::query()
            ->with(['pulau', 'kapal'])
            ->orderByDesc('tanggal_berangkat')
            ->orderBy('jam_berangkat')
            ->paginate(15)
            ->through(function (JadwalKeberangkatan $jadwal) {
                $kapasitas = max(1, $jadwal->kapal->kapasitas_maks);
                $terisi = max(0, $kapasitas - $jadwal->sisa_kuota);
                $jadwal->kursi_terisi = $terisi;
                $jadwal->persen_okupansi = round(($terisi / $kapasitas) * 100, 1);

                return $jadwal;
            });

        return view('pengelola.dashboard', compact(
            'totalPendapatan',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'totalTransaksiLunas',
            'okupansiJadwal',
        ));
    }
}
