<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKeberangkatan;
use App\Models\Kapal;
use App\Models\Pemesanan;
use App\Models\Pulau;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_pulau' => Pulau::count(),
            'total_kapal' => Kapal::count(),
            'jadwal_aktif' => JadwalKeberangkatan::where('status_jadwal', 'tersedia')->count(),
            'pesanan_lunas' => Pemesanan::where('status_pesanan', 'lunas')->count(),
            'pesanan_pending' => Pemesanan::where('status_pesanan', 'pending')->count(),
            'pendapatan' => Pemesanan::where('status_pesanan', 'lunas')->sum('total_bayar'),
        ];

        $jadwalTerdekat = JadwalKeberangkatan::query()
            ->with(['pulau', 'kapal'])
            ->whereDate('tanggal_berangkat', '>=', now()->toDateString())
            ->orderBy('tanggal_berangkat')
            ->orderBy('jam_berangkat')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'jadwalTerdekat'));
    }
}
