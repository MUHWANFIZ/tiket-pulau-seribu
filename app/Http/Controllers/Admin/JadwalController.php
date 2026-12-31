<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKeberangkatan;
use App\Models\Kapal;
use App\Models\Pulau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(): View
    {
        $jadwalList = JadwalKeberangkatan::query()
            ->with(['pulau', 'kapal'])
            ->orderByDesc('tanggal_berangkat')
            ->orderBy('jam_berangkat')
            ->paginate(15);

        return view('admin.jadwal.index', compact('jadwalList'));
    }

    public function create(): View
    {
        $pulauList = Pulau::orderBy('dermaga_asal')->orderBy('nama_pulau')->get();
        $kapalList = Kapal::orderBy('nama_kapal')->get();

        return view('admin.jadwal.create', compact('pulauList', 'kapalList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_pulau' => ['required', 'exists:pulau,id_pulau'],
            'id_kapal' => ['required', 'exists:kapal,id_kapal'],
            'tanggal_berangkat' => ['required', 'date'],
            'jam_berangkat' => ['required', 'date_format:H:i'],
            'harga_tiket' => ['required', 'numeric', 'min:0'],
            'sisa_kuota' => ['nullable', 'integer', 'min:0'],
            'status_jadwal' => ['required', 'in:tersedia,penuh,berangkat,batal'],
        ]);

        if (! isset($validated['sisa_kuota'])) {
            $kapal = Kapal::findOrFail($validated['id_kapal']);
            $validated['sisa_kuota'] = $kapal->kapasitas_maks;
        }

        JadwalKeberangkatan::create($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal keberangkatan berhasil ditambahkan.');
    }

    public function edit(JadwalKeberangkatan $jadwal): View
    {
        $pulauList = Pulau::orderBy('dermaga_asal')->orderBy('nama_pulau')->get();
        $kapalList = Kapal::orderBy('nama_kapal')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'pulauList', 'kapalList'));
    }

    public function update(Request $request, JadwalKeberangkatan $jadwal): RedirectResponse
    {
        $validated = $request->validate([
            'id_pulau' => ['required', 'exists:pulau,id_pulau'],
            'id_kapal' => ['required', 'exists:kapal,id_kapal'],
            'tanggal_berangkat' => ['required', 'date'],
            'jam_berangkat' => ['required', 'date_format:H:i'],
            'harga_tiket' => ['required', 'numeric', 'min:0'],
            'sisa_kuota' => ['required', 'integer', 'min:0'],
            'status_jadwal' => ['required', 'in:tersedia,penuh,berangkat,batal'],
        ]);

        $jadwal->update($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal keberangkatan berhasil diperbarui.');
    }

    public function destroy(JadwalKeberangkatan $jadwal): RedirectResponse
    {
        if ($jadwal->pemesanan()->exists()) {
            return back()->withErrors(['jadwal' => 'Jadwal tidak dapat dihapus karena sudah memiliki pesanan.']);
        }

        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal keberangkatan berhasil dihapus.');
    }
}
