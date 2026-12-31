@extends('layouts.app')

@section('title', 'Laporan Pengelola Kapal')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow mb-1">Dashboard Pengelola Kapal</h1>
    <p class="text-xs text-text-muted mb-6">Pantau tingkat keterisian kursi (occupancy rate) dan rekapitulasi pendapatan tiket</p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-brand-yellow text-navy rounded-2xl p-4">
            <p class="text-[11px] font-extrabold uppercase">Total Pendapatan</p>
            <p class="text-lg font-extrabold mt-1 tabular-nums">Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-navy-elevated border border-white/10 rounded-2xl p-4">
            <p class="text-[11px] font-bold uppercase text-text-muted">Hari Ini</p>
            <p class="text-lg font-extrabold text-white mt-1 tabular-nums">Rp {{ number_format((float) $pendapatanHariIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-navy-elevated border border-white/10 rounded-2xl p-4">
            <p class="text-[11px] font-bold uppercase text-text-muted">Bulan Ini</p>
            <p class="text-lg font-extrabold text-white mt-1 tabular-nums">Rp {{ number_format((float) $pendapatanBulanIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-navy-elevated border border-white/10 rounded-2xl p-4">
            <p class="text-[11px] font-bold uppercase text-text-muted">Transaksi Lunas</p>
            <p class="text-2xl font-extrabold text-brand-yellow mt-1 tabular-nums">{{ $totalTransaksiLunas }}</p>
        </div>
    </div>

    <div class="bg-navy-elevated border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/10">
            <h2 class="text-sm font-bold uppercase tracking-wide text-white">Okupansi Kursi per Jadwal</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] uppercase bg-navy text-text-muted">
                    <tr>
                        <th class="px-4 py-3">Tanggal &amp; Jam</th>
                        <th class="px-4 py-3">Rute</th>
                        <th class="px-4 py-3">Kapal</th>
                        <th class="px-4 py-3 text-center">Terisi / Kapasitas</th>
                        <th class="px-4 py-3">Okupansi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($okupansiJadwal as $jadwal)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-semibold text-white">{{ $jadwal->tanggal_berangkat->format('d M Y') }}</span>
                                <span class="block text-xs text-text-muted">{{ substr($jadwal->jam_berangkat, 0, 5) }} WIB</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-brand-yellow font-semibold">{{ $jadwal->pulau->dermaga_asal }}</span>
                                <span class="text-text-muted">&rarr;</span>
                                <span class="text-white">{{ $jadwal->pulau->nama_pulau }}</span>
                            </td>
                            <td class="px-4 py-3 text-white/90">{{ $jadwal->kapal->nama_kapal }}</td>
                            <td class="px-4 py-3 text-center tabular-nums text-white">
                                {{ $jadwal->kursi_terisi }} / {{ $jadwal->kapal->kapasitas_maks }}
                            </td>
                            <td class="px-4 py-3 min-w-[140px]">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-navy rounded-full overflow-hidden">
                                        <div class="h-full bg-brand-yellow rounded-full" style="width: {{ min(100, $jadwal->persen_okupansi) }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-brand-yellow tabular-nums w-12 text-right">{{ $jadwal->persen_okupansi }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-xs text-text-muted">Belum ada data jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $okupansiJadwal->links() }}
    </div>
</div>
@endsection
