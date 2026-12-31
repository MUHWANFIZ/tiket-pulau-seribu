@extends('layouts.app')

@section('title', 'Manifest Penumpang')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Manifest Penumpang</h1>
            <p class="text-xs text-white mt-1">
                {{ $jadwal->pulau->dermaga_asal }} &rarr; {{ $jadwal->pulau->nama_pulau }} &bull;
                {{ $jadwal->kapal->nama_kapal }} &bull;
                {{ $jadwal->tanggal_berangkat->format('d M Y') }} {{ substr($jadwal->jam_berangkat, 0, 5) }} WIB
            </p>
        </div>
        <div class="flex gap-2 print:hidden">
            <a href="{{ route('admin.manifest.export', $jadwal) }}" class="bg-brand-yellow text-navy font-bold uppercase text-xs px-4 py-2.5 rounded-xl hover:bg-brand-hover transition">
                Export CSV
            </a>
            <button type="button" onclick="window.print()" class="border border-brand-yellow text-brand-yellow font-bold uppercase text-xs px-4 py-2.5 rounded-xl hover:bg-brand-yellow/10 transition cursor-pointer">
                Print Manifest
            </button>
        </div>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-3 gap-3 mb-5">
        <div class="bg-navy-elevated border border-white/10 rounded-2xl p-4 text-center">
            <p class="text-[11px] uppercase text-text-muted font-bold">Total Penumpang</p>
            <p class="text-2xl font-extrabold text-white tabular-nums mt-1">{{ $totalPenumpang }}</p>
        </div>
        <div class="bg-navy-elevated border border-emerald-500/40 rounded-2xl p-4 text-center">
            <p class="text-[11px] uppercase text-emerald-300 font-bold">Sudah Check-in</p>
            <p class="text-2xl font-extrabold text-emerald-300 tabular-nums mt-1">{{ $sudahCheckin }}</p>
        </div>
        <div class="bg-navy-elevated border border-brand-yellow/40 rounded-2xl p-4 text-center">
            <p class="text-[11px] uppercase text-brand-yellow font-bold">Belum Check-in</p>
            <p class="text-2xl font-extrabold text-brand-yellow tabular-nums mt-1">{{ $belumCheckin }}</p>
        </div>
    </div>

    {{-- Tabel Manifest --}}
    <div class="bg-white text-navy rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-brand-yellow text-navy uppercase font-extrabold">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Kode Booking</th>
                        <th class="px-4 py-3">NIK</th>
                        <th class="px-4 py-3">Nama Penumpang</th>
                        <th class="px-4 py-3 text-center">JK</th>
                        <th class="px-4 py-3 text-center">Kursi</th>
                        <th class="px-4 py-3 text-center">Check-in</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy/10">
                    @forelse($penumpangList as $index => $detail)
                        @php
                            $checkedIn = $detail->pemesanan->eTicket?->status_checkin === 'sudah';
                        @endphp
                        <tr>
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-mono font-bold">{{ $detail->pemesanan->kode_booking }}</td>
                            <td class="px-4 py-3 font-mono">{{ $detail->nik }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $detail->nama_penumpang }}</td>
                            <td class="px-4 py-3 text-center">{{ $detail->jenis_kelamin }}</td>
                            <td class="px-4 py-3 text-center font-mono font-bold">{{ $detail->nomor_kursi ?: '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full font-bold text-[10px] uppercase {{ $checkedIn ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $checkedIn ? 'Sudah' : 'Belum' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-navy/60">Belum ada penumpang lunas pada jadwal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
