@extends('layouts.app')

@section('title', 'Pencarian Jadwal Kapal')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow mb-4">Cari Jadwal Keberangkatan</h1>

    {{-- Form Pencarian Dark Navy dengan Garis Kuning --}}
    <form method="GET" action="{{ route('jadwal.index') }}" class="bg-navy-elevated border border-brand-yellow/60 rounded-2xl p-4 md:p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label for="dermaga_asal" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Dermaga Asal</label>
                <select id="dermaga_asal" name="dermaga_asal" class="w-full rounded-xl bg-navy border border-brand-yellow/60 px-3 py-2.5 text-sm text-white focus:outline-none focus:border-brand-yellow">
                    <option value="">Semua Dermaga</option>
                    @foreach($dermagaList as $dermaga)
                        <option value="{{ $dermaga }}" @selected(request('dermaga_asal') === $dermaga)>{{ $dermaga }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="pulau" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Pulau Tujuan</label>
                <select id="pulau" name="pulau" class="w-full rounded-xl bg-navy border border-brand-yellow/60 px-3 py-2.5 text-sm text-white focus:outline-none focus:border-brand-yellow">
                    <option value="">Semua Pulau</option>
                    @foreach($pulauList->unique('nama_pulau') as $pulau)
                        <option value="{{ $pulau->nama_pulau }}" @selected(request('pulau') === $pulau->nama_pulau)>{{ $pulau->nama_pulau }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tanggal_berangkat" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Tanggal Berangkat</label>
                <select id="tanggal_berangkat" name="tanggal_berangkat"
                    class="w-full rounded-xl bg-navy border border-brand-yellow/60 px-3 py-2.5 text-sm text-white focus:outline-none focus:border-brand-yellow">
                    <option value="">Semua Tanggal Mendatang</option>
                    @foreach($tanggalTersedia as $tgl)
                        <option value="{{ $tgl }}" @selected(request('tanggal_berangkat') === $tgl)>
                            {{ \Carbon\Carbon::parse($tgl)->locale('id')->translatedFormat('D, d M Y') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 items-end">
                <div class="flex-1">
                    <label for="jumlah_penumpang" class="block text-xs font-semibold uppercase tracking-wide text-brand-yellow mb-1.5">Penumpang</label>
                    <input id="jumlah_penumpang" type="number" name="jumlah_penumpang" min="1" max="20" value="{{ $jumlahPenumpang }}"
                        class="w-full rounded-xl bg-navy border border-brand-yellow/60 px-3 py-2.5 text-sm text-white tabular-nums focus:outline-none focus:border-brand-yellow">
                </div>
                <button type="submit" class="bg-brand-yellow text-navy font-bold uppercase tracking-wide rounded-xl py-2.5 px-6 hover:bg-brand-hover transition cursor-pointer shrink-0">
                    Cari
                </button>
            </div>
        </div>
    </form>

    {{-- Daftar Hasil Jadwal --}}
    <div class="space-y-4">
        @forelse($jadwalList as $jadwal)
            <div class="bg-navy-elevated border border-white/10 rounded-2xl p-4 md:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:border-brand-yellow/60 transition">
                <div class="flex items-start gap-4">
                    @if($jadwal->pulau->gambar)
                        <img src="{{ asset($jadwal->pulau->gambar) }}" alt="{{ $jadwal->pulau->nama_pulau }}" class="hidden sm:block w-24 h-20 rounded-xl object-cover shrink-0 border border-white/10">
                    @endif
                    <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wide bg-brand-yellow text-navy px-2.5 py-0.5 rounded-md">
                            {{ $jadwal->pulau->dermaga_asal }}
                        </span>
                        <span class="text-xs text-brand-yellow font-bold">&rarr;</span>
                        <span class="text-sm font-bold text-white uppercase">{{ $jadwal->pulau->nama_pulau }}</span>
                    </div>
                    <p class="text-sm font-semibold text-white">
                        {{ $jadwal->kapal->nama_kapal }}
                        <span class="text-xs font-normal text-text-muted">({{ $jadwal->kapal->jenis_kapal }})</span>
                    </p>
                    <p class="text-xs text-text-muted">
                        {{ $jadwal->tanggal_berangkat->translatedFormat('d F Y') }} &bull;
                        Berangkat <span class="text-white font-semibold">{{ substr($jadwal->jam_berangkat, 0, 5) }} WIB</span> &bull;
                        Sisa kuota: <span class="text-brand-yellow font-bold tabular-nums">{{ $jadwal->sisa_kuota }}</span> / {{ $jadwal->kapal->kapasitas_maks }}
                    </p>
                    </div>
                </div>

                <div class="flex md:flex-col items-center md:items-end justify-between gap-2 pt-3 md:pt-0 border-t md:border-t-0 border-white/10">
                    <div class="text-left md:text-right">
                        <span class="block text-[11px] text-text-muted">Harga / penumpang</span>
                        <span class="text-xl font-extrabold text-brand-yellow tabular-nums">
                            Rp {{ number_format((float) $jadwal->harga_tiket, 0, ',', '.') }}
                        </span>
                    </div>
                    <a href="{{ route('booking.checkout', ['jadwal' => $jadwal->id_jadwal, 'jumlah_penumpang' => $jumlahPenumpang]) }}"
                        class="bg-brand-yellow text-navy font-bold uppercase tracking-wide text-xs rounded-xl py-2.5 px-5 hover:bg-brand-hover transition">
                        Pilih Jadwal
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-navy-elevated border border-white/10 rounded-2xl p-8 text-center">
                <p class="text-base font-bold text-white">Jadwal tidak ditemukan</p>
                <p class="text-xs text-text-muted mt-1">Coba ubah tanggal keberangkatan, dermaga asal, atau jumlah penumpang.</p>
                <a href="{{ route('jadwal.index') }}" class="inline-block mt-4 bg-brand-yellow text-navy font-bold text-xs uppercase px-5 py-2.5 rounded-xl">Reset Filter</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $jadwalList->links() }}
    </div>
</div>
@endsection
