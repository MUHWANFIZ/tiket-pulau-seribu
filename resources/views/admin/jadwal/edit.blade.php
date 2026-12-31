@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6">
    <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow mb-5">Edit Jadwal Keberangkatan</h1>

    <form method="POST" action="{{ route('admin.jadwal.update', $jadwal) }}" class="bg-navy-elevated border border-brand-yellow/40 rounded-2xl p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Rute / Pulau Tujuan</label>
            <select name="id_pulau" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
                @foreach($pulauList as $pulau)
                    <option value="{{ $pulau->id_pulau }}" @selected(old('id_pulau', $jadwal->id_pulau) == $pulau->id_pulau)>
                        {{ $pulau->dermaga_asal }} &rarr; {{ $pulau->nama_pulau }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Kapal</label>
            <select name="id_kapal" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
                @foreach($kapalList as $kapal)
                    <option value="{{ $kapal->id_kapal }}" @selected(old('id_kapal', $jadwal->id_kapal) == $kapal->id_kapal)>
                        {{ $kapal->nama_kapal }} ({{ $kapal->jenis_kapal }}, kap. {{ $kapal->kapasitas_maks }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Tanggal</label>
                <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', $jadwal->tanggal_berangkat->format('Y-m-d')) }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Jam (WIB)</label>
                <input type="time" name="jam_berangkat" value="{{ old('jam_berangkat', substr($jadwal->jam_berangkat, 0, 5)) }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-4 py-2.5 text-sm text-white">
            </div>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Harga (Rp)</label>
                <input type="number" name="harga_tiket" min="0" step="1000" value="{{ old('harga_tiket', (int) $jadwal->harga_tiket) }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-3 py-2.5 text-sm text-white tabular-nums">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Sisa Kuota</label>
                <input type="number" name="sisa_kuota" min="0" value="{{ old('sisa_kuota', $jadwal->sisa_kuota) }}" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-3 py-2.5 text-sm text-white tabular-nums">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-brand-yellow mb-1.5">Status</label>
                <select name="status_jadwal" required class="w-full rounded-xl bg-navy border border-brand-yellow/50 px-3 py-2.5 text-sm text-white">
                    @foreach(['tersedia', 'penuh', 'berangkat', 'batal'] as $status)
                        <option value="{{ $status }}" @selected(old('status_jadwal', $jadwal->status_jadwal) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-brand-yellow text-navy font-bold uppercase text-xs px-6 py-3 rounded-xl hover:bg-brand-hover transition cursor-pointer">Perbarui</button>
            <a href="{{ route('admin.jadwal.index') }}" class="border border-white/20 text-white font-bold uppercase text-xs px-6 py-3 rounded-xl">Batal</a>
        </div>
    </form>
</div>
@endsection
