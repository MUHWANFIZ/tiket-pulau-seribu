<?php

namespace App\Http\Controllers;

use App\Models\JadwalKeberangkatan;
use App\Models\Pulau;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $dermagaList = Pulau::query()
            ->select('dermaga_asal')
            ->distinct()
            ->orderBy('dermaga_asal')
            ->pluck('dermaga_asal');

        $pulauList = Pulau::query()
            ->orderBy('dermaga_asal')
            ->orderBy('nama_pulau')
            ->get();

        $today = now()->toDateString();

        $tanggalTersedia = JadwalKeberangkatan::query()
            ->select('tanggal_berangkat')
            ->where('status_jadwal', 'tersedia')
            ->whereDate('tanggal_berangkat', '>=', $today)
            ->distinct()
            ->orderBy('tanggal_berangkat')
            ->pluck('tanggal_berangkat')
            ->map(fn ($date) => $date instanceof \Carbon\CarbonInterface ? $date->toDateString() : (string) $date)
            ->unique()
            ->values();

        $jumlahPenumpang = max(1, (int) $request->input('jumlah_penumpang', 1));

        $query = JadwalKeberangkatan::query()
            ->with(['pulau', 'kapal'])
            ->where('status_jadwal', 'tersedia')
            ->where('sisa_kuota', '>=', $jumlahPenumpang);

        if ($request->filled('dermaga_asal')) {
            $dermaga = $request->input('dermaga_asal');
            $query->whereHas('pulau', fn ($q) => $q->where('dermaga_asal', $dermaga));
        }

        if ($request->filled('pulau')) {
            $pulau = $request->input('pulau');
            $query->whereHas('pulau', fn ($q) => $q->where('nama_pulau', $pulau)->orWhere('slug', $pulau));
        }

        $selectedTanggal = $request->input('tanggal_berangkat');
        if ($selectedTanggal && $selectedTanggal >= $today) {
            $query->whereDate('tanggal_berangkat', $selectedTanggal);
        } else {
            $query->whereDate('tanggal_berangkat', '>=', $today);
        }

        $jadwalList = $query
            ->orderBy('tanggal_berangkat')
            ->orderBy('jam_berangkat')
            ->paginate(12)
            ->withQueryString();

        return view('jadwal.index', compact(
            'jadwalList',
            'dermagaList',
            'pulauList',
            'tanggalTersedia',
            'jumlahPenumpang',
        ));
    }
}
