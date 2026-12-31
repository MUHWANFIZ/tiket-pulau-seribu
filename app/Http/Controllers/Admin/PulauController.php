<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pulau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PulauController extends Controller
{
    public function index(): View
    {
        $pulauList = Pulau::query()
            ->orderBy('dermaga_asal')
            ->orderBy('nama_pulau')
            ->paginate(15);

        return view('admin.pulau.index', compact('pulauList'));
    }

    public function create(): View
    {
        return view('admin.pulau.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pulau' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:pulau,slug'],
            'dermaga_asal' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug($validated['nama_pulau'].'-'.$validated['dermaga_asal']);

        Pulau::create($validated);

        return redirect()
            ->route('admin.pulau.index')
            ->with('success', 'Data pulau berhasil ditambahkan.');
    }

    public function edit(Pulau $pulau): View
    {
        return view('admin.pulau.edit', compact('pulau'));
    }

    public function update(Request $request, Pulau $pulau): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pulau' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'unique:pulau,slug,'.$pulau->id_pulau.',id_pulau'],
            'dermaga_asal' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

        $pulau->update($validated);

        return redirect()
            ->route('admin.pulau.index')
            ->with('success', 'Data pulau berhasil diperbarui.');
    }

    public function destroy(Pulau $pulau): RedirectResponse
    {
        if ($pulau->jadwalKeberangkatan()->exists()) {
            return back()->withErrors(['pulau' => 'Pulau tidak dapat dihapus karena masih memiliki jadwal keberangkatan.']);
        }

        $pulau->delete();

        return redirect()
            ->route('admin.pulau.index')
            ->with('success', 'Data pulau berhasil dihapus.');
    }
}
