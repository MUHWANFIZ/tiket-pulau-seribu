@extends('layouts.app')

@section('title', 'Tambah Pulau')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6">
    <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow mb-5">Tambah Data Pulau</h1>

    <form method="POST" action="{{ route('admin.pulau.store') }}" class="bg-navy-elevated border border-brand-yellow/40 rounded-2xl p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Nama Pulau</label>
            <input type="text" name="nama_pulau" value="{{ old('nama_pulau') }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Slug (opsional)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm font-mono text-white">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Dermaga Asal</label>
            <select name="dermaga_asal" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
                <option value="Kali Adem" @selected(old('dermaga_asal') === 'Kali Adem')>Kali Adem</option>
                <option value="Marina Ancol" @selected(old('dermaga_asal') === 'Marina Ancol')>Marina Ancol</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-brand-yellow text-navy font-bold uppercase text-xs px-6 py-3 rounded-xl hover:bg-brand-hover transition cursor-pointer">Simpan</button>
            <a href="{{ route('admin.pulau.index') }}" class="border border-white/20 text-white font-bold uppercase text-xs px-6 py-3 rounded-xl">Batal</a>
        </div>
    </form>
</div>
@endsection
