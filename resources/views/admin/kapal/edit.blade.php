@extends('layouts.app')

@section('title', 'Edit Kapal')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6">
    <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow mb-5">Edit Data Kapal</h1>

    <form method="POST" action="{{ route('admin.kapal.update', $kapal) }}" class="bg-navy-elevated border border-brand-yellow/40 rounded-2xl p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Nama Kapal</label>
            <input type="text" name="nama_kapal" value="{{ old('nama_kapal', $kapal->nama_kapal) }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Jenis Kapal</label>
            <input type="text" name="jenis_kapal" value="{{ old('jenis_kapal', $kapal->jenis_kapal) }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Kapasitas Maksimal</label>
            <input type="number" name="kapasitas_maks" min="1" value="{{ old('kapasitas_maks', $kapal->kapasitas_maks) }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white tabular-nums">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-brand-yellow text-navy font-bold uppercase text-xs px-6 py-3 rounded-xl hover:bg-brand-hover transition cursor-pointer">Perbarui</button>
            <a href="{{ route('admin.kapal.index') }}" class="border border-white/20 text-white font-bold uppercase text-xs px-6 py-3 rounded-xl">Batal</a>
        </div>
    </form>
</div>
@endsection
