@extends('layouts.app')

@section('title', 'Dashboard Admin Pelabuhan')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Dashboard Admin Pelabuhan</h1>
            <p class="text-xs text-text-muted mt-0.5">Kelola data master, validasi check-in QR, dan cetak manifest penumpang</p>
        </div>
        <a href="{{ route('admin.checkin.index') }}" class="bg-brand-yellow text-navy font-bold uppercase text-xs tracking-wide px-5 py-2.5 rounded-xl hover:bg-brand-hover transition">
            Buka Scanner QR
        </a>
    </div>

    {{-- Navigasi Cepat Admin --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <a href="{{ route('admin.pulau.index') }}" class="bg-navy-elevated border border-brand-yellow/40 rounded-2xl p-4 hover:border-brand-yellow transition">
            <p class="text-xs font-bold uppercase text-brand-yellow">Pulau</p>
            <p class="text-2xl font-extrabold text-white mt-1 tabular-nums">{{ $stats['total_pulau'] }}</p>
        </a>
        <a href="{{ route('admin.kapal.index') }}" class="bg-navy-elevated border border-brand-yellow/40 rounded-2xl p-4 hover:border-brand-yellow transition">
            <p class="text-xs font-bold uppercase text-brand-yellow">Kapal</p>
            <p class="text-2xl font-extrabold text-white mt-1 tabular-nums">{{ $stats['total_kapal'] }}</p>
        </a>
        <a href="{{ route('admin.jadwal.index') }}" class="bg-navy-elevated border border-brand-yellow/40 rounded-2xl p-4 hover:border-brand-yellow transition">
            <p class="text-xs font-bold uppercase text-brand-yellow">Jadwal Aktif</p>
            <p class="text-2xl font-extrabold text-white mt-1 tabular-nums">{{ $stats['jadwal_aktif'] }}</p>
        </a>
        <div class="bg-brand-yellow text-navy rounded-2xl p-4">
            <p class="text-xs font-extrabold uppercase">Pendapatan Lunas</p>
            <p class="text-lg font-extrabold mt-1 tabular-nums">Rp {{ number_format((float) $stats['pendapatan'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-navy-elevated border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between">
            <h2 class="text-sm font-bold uppercase tracking-wide text-white">Jadwal Keberangkatan Terdekat</h2>
            <a href="{{ route('admin.jadwal.create') }}" class="text-xs font-bold text-brand-yellow hover:underline">+ Tambah Jadwal</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] uppercase bg-navy text-text-muted">
                    <tr>
                        <th class="px-4 py-3">Tanggal &amp; Jam</th>
                        <th class="px-4 py-3">Rute</th>
                        <th class="px-4 py-3">Kapal</th>
                        <th class="px-4 py-3 text-center">Kuota</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($jadwalTerdekat as $jadwal)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-semibold text-white">{{ $jadwal->tanggal_berangkat->format('d M Y') }}</span>
                                <span class="block text-xs text-text-muted">{{ substr($jadwal->jam_berangkat, 0, 5) }} WIB</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-brand-yellow font-semibold">{{ $jadwal->pulau->dermaga_asal }}</span>
                                <span class="text-text-muted">&rarr;</span>
                                <span class="text-white font-semibold">{{ $jadwal->pulau->nama_pulau }}</span>
                            </td>
                            <td class="px-4 py-3 text-white/90">{{ $jadwal->kapal->nama_kapal }}</td>
                            <td class="px-4 py-3 text-center tabular-nums">
                                <span class="text-brand-yellow font-bold">{{ $jadwal->sisa_kuota }}</span> / {{ $jadwal->kapal->kapasitas_maks }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.manifest.show', $jadwal) }}" class="text-xs font-bold uppercase bg-brand-yellow text-navy px-3 py-1.5 rounded-lg hover:bg-brand-hover transition">
                                    Manifest
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-xs text-text-muted">Belum ada jadwal terdekat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
