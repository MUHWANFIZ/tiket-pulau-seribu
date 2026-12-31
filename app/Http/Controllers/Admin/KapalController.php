<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kapal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KapalController extends Controller
{
    public function index(): View
    {
        $kapalList = Kapal::query()
            ->orderBy('nama_kapal')
            ->paginate(15);

        return view('admin.kapal.index', compact('kapalList'));
    }

    public function create(): View
    {
        return view('admin.kapal.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kapal' => ['required', 'string', 'max:100'],
            'jenis_kapal' => ['required', 'string', 'max:50'],
            'kapasitas_maks' => ['required', 'integer', 'min:1'],
        ]);

        Kapal::create($validated);

        return redirect()
            ->route('admin.kapal.index')
            ->with('success', 'Data kapal berhasil ditambahkan.');
    }

    public function edit(Kapal $kapal): View
    {
        return view('admin.kapal.edit', compact('kapal'));
    }

    public function update(Request $request, Kapal $kapal): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kapal' => ['required', 'string', 'max:100'],
            'jenis_kapal' => ['required', 'string', 'max:50'],
            'kapasitas_maks' => ['required', 'integer', 'min:1'],
        ]);

        $kapal->update($validated);

        return redirect()
            ->route('admin.kapal.index')
            ->with('success', 'Data kapal berhasil diperbarui.');
    }

    public function destroy(Kapal $kapal): RedirectResponse
    {
        if ($kapal->jadwalKeberangkatan()->exists()) {
            return back()->withErrors(['kapal' => 'Kapal tidak dapat dihapus karena masih memiliki jadwal keberangkatan.']);
        }

        $kapal->delete();

        return redirect()
            ->route('admin.kapal.index')
            ->with('success', 'Data kapal berhasil dihapus.');
    }
}
