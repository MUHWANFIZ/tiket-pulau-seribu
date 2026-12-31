<?php

namespace App\Http\Controllers;

use App\Models\JadwalKeberangkatan;
use App\Models\Pulau;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $pulauList = Pulau::query()
            ->select('nama_pulau', 'slug', 'dermaga_asal', 'deskripsi', 'gambar')
            ->where('dermaga_asal', 'Kali Adem')
            ->orderBy('nama_pulau')
            ->get();

        $jadwalPopuler = JadwalKeberangkatan::query()
            ->with(['pulau', 'kapal'])
            ->where('status_jadwal', 'tersedia')
            ->whereDate('tanggal_berangkat', '>=', now()->toDateString())
            ->orderBy('tanggal_berangkat')
            ->orderBy('jam_berangkat')
            ->limit(6)
            ->get();

        return view('home', compact('pulauList', 'jadwalPopuler'));
    }
}
