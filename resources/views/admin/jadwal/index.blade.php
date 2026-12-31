@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Kelola Jadwal Keberangkatan</h1>
        <a href="{{ route('admin.jadwal.create') }}" class="bg-brand-yellow text-navy font-bold uppercase text-xs px-4 py-2.5 rounded-xl hover:bg-brand-hover transition">+ Tambah Jadwal</a>
    </div>

    <div class="bg-navy-elevated border border-white/10 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] uppercase bg-navy text-text-muted">
                    <tr>
                        <th class="px-4 py-3">Tanggal &amp; Jam</th>
                        <th class="px-4 py-3">Rute</th>
                        <th class="px-4 py-3">Kapal</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3 text-center">Kuota</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach($jadwalList as $jadwal)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-semibold text-white">{{ $jadwal->tanggal_berangkat->format('d M Y') }}</span>
                                <span class="block text-xs text-text-muted">{{ substr($jadwal->jam_berangkat, 0, 5) }} WIB</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-brand-yellow font-semibold">{{ $jadwal->pulau->dermaga_asal }}</span> &rarr;
                                <span class="text-white">{{ $jadwal->pulau->nama_pulau }}</span>
                            </td>
                            <td class="px-4 py-3 text-white/90">{{ $jadwal->kapal->nama_kapal }}</td>
                            <td class="px-4 py-3 tabular-nums text-white">Rp {{ number_format((float) $jadwal->harga_tiket, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center tabular-nums text-brand-yellow font-bold">{{ $jadwal->sisa_kuota }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-white/10 text-white">{{ $jadwal->status_jadwal }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.manifest.show', $jadwal) }}" class="text-xs font-bold text-emerald-300 hover:underline">Manifest</a>
                                <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="text-xs font-bold text-brand-yellow hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.jadwal.destroy', $jadwal) }}" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-400 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $jadwalList->links() }}</div>
</div>
@endsection
