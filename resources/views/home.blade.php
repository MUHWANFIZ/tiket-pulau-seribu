@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- Hero Banner --}}
<section class="relative overflow-hidden bg-navy border-b border-white/10">
    <img src="{{ asset('images/hero-kapal.jpg') }}" alt="Speedboat menuju Kepulauan Seribu" class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/85 to-navy/30"></div>
    <div class="relative max-w-5xl mx-auto px-4 py-12 md:py-20">
        <div class="max-w-2xl">
            <div class="flex items-center gap-3 mb-4">
                <img src="{{ asset('images/logo-pulau-seribu.jpg') }}" alt="Logo Pulau Seribu" class="w-12 h-12 rounded-2xl object-cover shadow-lg ring-2 ring-brand-yellow/40">
                <span class="inline-block text-[11px] font-bold uppercase tracking-widest bg-brand-yellow/15 text-brand-yellow border border-brand-yellow/40 rounded-full px-3 py-1">
                    Resmi &bull; Kali Adem &amp; Marina Ancol
                </span>
            </div>
            <h1 class="text-2xl md:text-4xl font-extrabold uppercase tracking-wide text-white leading-tight">
                Jelajahi <span class="text-brand-yellow">Pulau Seribu</span> Tanpa Antre di Loket
            </h1>
            <p class="text-sm md:text-base text-text-muted mt-3 leading-relaxed">
                Cek kuota kapal real-time, kunci kursi otomatis, bayar digital, dan dapatkan E-Ticket QR Code siap pindai di dermaga.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('jadwal.index') }}" class="bg-brand-yellow text-navy font-bold uppercase tracking-wide text-sm rounded-xl py-3 px-6 hover:bg-brand-hover transition">
                    Cari Jadwal Kapal
                </a>
                <a href="#katalog-pulau" class="border border-brand-yellow/60 text-brand-yellow font-bold uppercase tracking-wide text-sm rounded-xl py-3 px-6 hover:bg-brand-yellow/10 transition">
                    Lihat Destinasi
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Menu Utama Grid 3x2 --}}
<section class="max-w-5xl mx-auto px-4 py-8">
    <h2 class="text-sm font-bold uppercase tracking-wider text-brand-yellow mb-4">Menu Utama</h2>
    <div class="grid grid-cols-3 md:grid-cols-6 gap-3.5">
        {{-- 1. Pesan Tiket --}}
        <a href="{{ route('jadwal.index') }}" class="group flex flex-col items-center text-center gap-2">
            <div class="w-full aspect-square max-w-[88px] rounded-2xl bg-brand-yellow text-navy flex items-center justify-center group-hover:bg-brand-hover group-hover:-translate-y-0.5 transition shadow-lg ring-1 ring-white/20">
                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M4 5a2 2 0 0 0-2 2v2.5a2.5 2.5 0 0 1 0 5V17a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2.5a2.5 2.5 0 0 1 0-5V7a2 2 0 0 0-2-2H4Zm5 4h6a1 1 0 1 1 0 2H9a1 1 0 1 1 0-2Zm0 4h4a1 1 0 1 1 0 2H9a1 1 0 1 1 0-2Z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-white group-hover:text-brand-yellow transition">Pesan Tiket</span>
        </a>

        {{-- 2. Speedboat --}}
        <a href="{{ route('jadwal.index', ['dermaga_asal' => 'Marina Ancol']) }}" class="group flex flex-col items-center text-center gap-2">
            <div class="w-full aspect-square max-w-[88px] rounded-2xl bg-brand-yellow text-navy flex items-center justify-center group-hover:bg-brand-hover group-hover:-translate-y-0.5 transition shadow-lg ring-1 ring-white/20">
                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 3a1 1 0 0 1 .92.61L15.19 9H19a2 2 0 0 1 1.94 2.49l-.83 3.31A4.99 4.99 0 0 1 16 17c-1.1 0-2.12-.36-2.94-.96a1.8 1.8 0 0 0-2.12 0A4.99 4.99 0 0 1 8 17a4.99 4.99 0 0 1-4.11-2.2l-.83-3.31A2 2 0 0 1 5 9h3.81l2.27-5.39A1 1 0 0 1 12 3Zm0 3.09L10.98 9h2.04L12 6.09ZM3 19c1.2 0 2.2-.5 3-1.2.8.7 1.8 1.2 3 1.2s2.2-.5 3-1.2c.8.7 1.8 1.2 3 1.2s2.2-.5 3-1.2c.8.7 1.8 1.2 3 1.2a1 1 0 1 1 0 2c-1.2 0-2.2-.36-3-1-.8.64-1.8 1-3 1s-2.2-.36-3-1c-.8.64-1.8 1-3 1s-2.2-.36-3-1c-.8.64-1.8 1-3 1a1 1 0 1 1 0-2Z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-white group-hover:text-brand-yellow transition">Speedboat</span>
        </a>

        {{-- 3. Jadwal Kapal --}}
        <a href="{{ route('jadwal.index') }}" class="group flex flex-col items-center text-center gap-2">
            <div class="w-full aspect-square max-w-[88px] rounded-2xl bg-brand-yellow text-navy flex items-center justify-center group-hover:bg-brand-hover group-hover:-translate-y-0.5 transition shadow-lg ring-1 ring-white/20">
                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v2H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Zm15 9v8a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-8h20Zm-14 3a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2H8Zm6 0a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2h-2Zm-6 4a1 1 0 1 0 0 2h5a1 1 0 1 0 0-2H8Z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-white group-hover:text-brand-yellow transition">Jadwal Kapal</span>
        </a>

        {{-- 4. E-Ticket --}}
        <a href="{{ auth()->check() ? route('booking.index') : route('login') }}" class="group flex flex-col items-center text-center gap-2">
            <div class="w-full aspect-square max-w-[88px] rounded-2xl bg-brand-yellow text-navy flex items-center justify-center group-hover:bg-brand-hover group-hover:-translate-y-0.5 transition shadow-lg ring-1 ring-white/20">
                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4Zm2 2v2h4V6H5Zm8-2a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1V4Zm2 2v2h4V6h-4ZM3 14a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-6Zm2 2v2h4v-2H5Zm8-2h2v2h-2v-2Zm4 0h4v4h-2v-2h-2v-2Zm-4 4h4v3h-4v-3Zm6 1h2v2h-2v-2Z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-white group-hover:text-brand-yellow transition">E-Ticket</span>
        </a>

        {{-- 5. Info Dermaga --}}
        <a href="{{ route('jadwal.index', ['dermaga_asal' => 'Kali Adem']) }}" class="group flex flex-col items-center text-center gap-2">
            <div class="w-full aspect-square max-w-[88px] rounded-2xl bg-brand-yellow text-navy flex items-center justify-center group-hover:bg-brand-hover group-hover:-translate-y-0.5 transition shadow-lg ring-1 ring-white/20">
                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 4.65 5.47 11.41 6.24 12.33a1 1 0 0 0 1.52 0C13.53 20.41 19 13.65 19 9a7 7 0 0 0-7-7Zm0 10a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-white group-hover:text-brand-yellow transition">Info Dermaga</span>
        </a>

        {{-- 6. Keberangkatan --}}
        <a href="#jadwal-terdekat" class="group flex flex-col items-center text-center gap-2">
            <div class="w-full aspect-square max-w-[88px] rounded-2xl bg-brand-yellow text-navy flex items-center justify-center group-hover:bg-brand-hover group-hover:-translate-y-0.5 transition shadow-lg ring-1 ring-white/20">
                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 5v4.59l3.3 3.3a1 1 0 1 1-1.42 1.41l-3.59-3.59A1 1 0 0 1 11 12V7a1 1 0 1 1 2 0Z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-white group-hover:text-brand-yellow transition">Keberangkatan</span>
        </a>
    </div>
</section>

{{-- Katalog Pulau --}}
<section id="katalog-pulau" class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-brand-yellow">Destinasi Pulau Populer</h2>
        <a href="{{ route('jadwal.index') }}" class="text-xs font-semibold text-white/80 hover:text-brand-yellow transition">Lihat semua &rarr;</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($pulauList as $pulau)
            <a href="{{ route('jadwal.index', ['pulau' => $pulau->nama_pulau]) }}" class="group bg-navy-elevated border border-white/10 rounded-2xl overflow-hidden hover:border-brand-yellow/60 transition">
                <div class="aspect-[4/3] overflow-hidden bg-navy relative">
                    <img src="{{ asset($pulau->gambar) }}" alt="{{ $pulau->nama_pulau }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/70 via-transparent to-transparent"></div>
                </div>
                <div class="p-3">
                    <h3 class="text-sm font-bold text-white group-hover:text-brand-yellow transition">{{ $pulau->nama_pulau }}</h3>
                    <p class="text-[11px] text-text-muted mt-1 line-clamp-2">{{ $pulau->deskripsi }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Jadwal Terdekat --}}
<section id="jadwal-terdekat" class="max-w-5xl mx-auto px-4 py-6">
    <h2 class="text-sm font-bold uppercase tracking-wider text-brand-yellow mb-4">Jadwal Keberangkatan Terdekat</h2>
    <div class="grid md:grid-cols-2 gap-4">
        @forelse($jadwalPopuler as $jadwal)
            <div class="bg-navy-elevated border border-white/10 rounded-2xl p-4 flex items-center justify-between gap-4 hover:border-brand-yellow/50 transition">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-brand-yellow uppercase tracking-wide">
                        {{ $jadwal->pulau->dermaga_asal }} &rarr; {{ $jadwal->pulau->nama_pulau }}
                    </p>
                    <p class="text-sm font-bold text-white mt-1 truncate">{{ $jadwal->kapal->nama_kapal }} &bull; <span class="font-normal text-text-muted">{{ $jadwal->kapal->jenis_kapal }}</span></p>
                    <p class="text-xs text-text-muted mt-1">
                        {{ $jadwal->tanggal_berangkat->format('d M Y') }} &bull; {{ substr($jadwal->jam_berangkat, 0, 5) }} WIB &bull; Sisa {{ $jadwal->sisa_kuota }} kursi
                    </p>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-base font-extrabold text-white tabular-nums">
                        Rp {{ number_format((float) $jadwal->harga_tiket, 0, ',', '.') }}
                    </p>
                    <a href="{{ route('booking.checkout', $jadwal) }}" class="inline-block mt-2 bg-brand-yellow text-navy text-xs font-bold uppercase px-3 py-1.5 rounded-lg hover:bg-brand-hover transition">
                        Pesan
                    </a>
                </div>
            </div>
        @empty
            <p class="text-sm text-text-muted col-span-2">Belum ada jadwal keberangkatan tersedia saat ini.</p>
        @endforelse
    </div>
</section>

{{-- Wave Accent Dekorasi Bawah --}}
<div class="relative mt-8 overflow-hidden">
    <svg viewBox="0 0 1440 80" class="w-full h-12 md:h-16 fill-brand-yellow" preserveAspectRatio="none">
        <path d="M0,40 C240,90 480,-10 720,40 C960,90 1200,-10 1440,40 L1440,80 L0,80 Z"></path>
    </svg>
    <div class="bg-brand-yellow text-navy py-6 px-4 text-center">
        <p class="text-sm md:text-base font-extrabold uppercase tracking-wide">Siap Berangkat ke Pulau Impian Anda?</p>
        <p class="text-xs font-medium mt-1 opacity-80">Konfirmasi instan &bull; Kuota real-time &bull; E-Ticket QR Code</p>
    </div>
</div>
@endsection
