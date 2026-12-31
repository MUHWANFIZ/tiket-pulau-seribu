@extends('layouts.app')

@section('title', 'Checkout & Data Penumpang')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow mb-4">Ringkasan &amp; Data Penumpang</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
        {{-- Kolom Kanan (Sticky di Desktop): Kartu Rute Kuning --}}
        <aside class="md:col-span-1 md:order-2 md:sticky md:top-20">
            <div class="bg-brand-yellow text-navy rounded-2xl p-5 shadow-lg">
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest bg-navy text-brand-yellow px-2.5 py-1 rounded-md mb-3">
                    Ringkasan Perjalanan
                </span>
                <h2 class="text-base font-extrabold uppercase leading-snug">
                    {{ $jadwal->pulau->dermaga_asal }} &rarr; {{ $jadwal->pulau->nama_pulau }}
                </h2>
                <div class="mt-3 space-y-1.5 text-xs font-semibold border-t border-navy/20 pt-3">
                    <div class="flex justify-between">
                        <span class="opacity-75">Kapal</span>
                        <span>{{ $jadwal->kapal->nama_kapal }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="opacity-75">Jenis</span>
                        <span>{{ $jadwal->kapal->jenis_kapal }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="opacity-75">Tanggal</span>
                        <span>{{ $jadwal->tanggal_berangkat->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="opacity-75">Jam Berangkat</span>
                        <span>{{ substr($jadwal->jam_berangkat, 0, 5) }} WIB</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="opacity-75">Sisa Kuota</span>
                        <span class="tabular-nums">{{ $jadwal->sisa_kuota }} kursi</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="opacity-75">Jumlah Penumpang</span>
                        <span class="tabular-nums">{{ $jumlahPenumpang }} orang</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t-2 border-navy/20 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase">Total Bayar</span>
                    <span class="text-xl font-extrabold tabular-nums">
                        Rp {{ number_format((float) $jadwal->harga_tiket * $jumlahPenumpang, 0, ',', '.') }}
                    </span>
                </div>
                <p class="text-[11px] font-medium opacity-75 mt-2">
                    Kuota akan dikunci otomatis selama 15 menit setelah Anda menekan tombol lanjut.
                </p>
            </div>
        </aside>

        {{-- Kolom Kiri: Form Data Penumpang --}}
        <form method="POST" action="{{ route('booking.store') }}" class="md:col-span-2 md:order-1 space-y-4">
            @csrf
            <input type="hidden" name="id_jadwal" value="{{ $jadwal->id_jadwal }}">

            @php
                $kursiPrefill = array_filter(explode(',', (string) request('seats', '')));
            @endphp

            @for($i = 0; $i < $jumlahPenumpang; $i++)
                <div class="bg-brand-yellow text-navy rounded-2xl p-5 shadow-md">
                    <h3 class="text-sm font-extrabold uppercase tracking-wide mb-4 flex items-center justify-between">
                        <span>Penumpang {{ $i + 1 }}</span>
                        <span class="text-[11px] font-mono bg-navy text-brand-yellow px-2 py-0.5 rounded">Wajib Sesuai KTP</span>
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase mb-1">Nama Lengkap</label>
                            <input type="text" name="penumpang[{{ $i }}][nama_penumpang]" required
                                value="{{ old("penumpang.{$i}.nama_penumpang", $i === 0 ? auth()->user()->name : '') }}"
                                placeholder="Nama sesuai identitas"
                                class="w-full rounded-xl bg-white border border-navy/20 px-3.5 py-2.5 text-sm text-navy placeholder:text-navy/40 focus:outline-none focus:ring-2 focus:ring-navy">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">NIK (16 Digit)</label>
                            <input type="text" name="penumpang[{{ $i }}][nik]" required minlength="16" maxlength="16" pattern="[0-9]{16}"
                                value="{{ old("penumpang.{$i}.nik") }}"
                                placeholder="3171xxxxxxxxxxxx"
                                class="w-full rounded-xl bg-white border border-navy/20 px-3.5 py-2.5 text-sm font-mono tracking-wider text-navy placeholder:text-navy/40 focus:outline-none focus:ring-2 focus:ring-navy">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">Jenis Kelamin</label>
                            <select name="penumpang[{{ $i }}][jenis_kelamin]" required
                                class="w-full rounded-xl bg-white border border-navy/20 px-3.5 py-2.5 text-sm text-navy focus:outline-none focus:ring-2 focus:ring-navy">
                                <option value="L" @selected(old("penumpang.{$i}.jenis_kelamin") === 'L')>Laki-laki (L)</option>
                                <option value="P" @selected(old("penumpang.{$i}.jenis_kelamin") === 'P')>Perempuan (P)</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase mb-1">Nomor Kursi (Opsional)</label>
                            <input type="text" name="penumpang[{{ $i }}][nomor_kursi]" maxlength="10"
                                value="{{ old("penumpang.{$i}.nomor_kursi", $kursiPrefill[$i] ?? '') }}"
                                placeholder="Contoh: A1 (atau pilih dari denah kursi)"
                                class="w-full rounded-xl bg-white border border-navy/20 px-3.5 py-2.5 text-sm font-mono uppercase text-navy placeholder:text-navy/40 focus:outline-none focus:ring-2 focus:ring-navy">
                        </div>
                    </div>
                </div>
            @endfor

            {{-- Dua tombol kuning berdampingan sesuai design.md --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <a href="{{ route('booking.seats', ['jadwal' => $jadwal->id_jadwal, 'jumlah_penumpang' => $jumlahPenumpang]) }}"
                    class="text-center border-2 border-brand-yellow text-brand-yellow font-bold uppercase tracking-wide text-sm rounded-xl py-3 px-6 hover:bg-brand-yellow/10 transition">
                    Pilih Kursi
                </a>
                <button type="submit"
                    class="bg-brand-yellow text-navy font-bold uppercase tracking-wide text-sm rounded-xl py-3 px-6 hover:bg-brand-hover transition cursor-pointer">
                    Lanjut ke Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
