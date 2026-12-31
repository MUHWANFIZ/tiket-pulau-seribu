@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Pesanan &amp; Tiket Saya</h1>
        <a href="{{ route('jadwal.index') }}" class="bg-brand-yellow text-navy font-bold text-xs uppercase px-4 py-2 rounded-xl hover:bg-brand-hover transition">
            + Pesan Tiket
        </a>
    </div>

    <div class="space-y-4">
        @forelse($pesananList as $pesanan)
            @php
                $badgeClasses = match($pesanan->status_pesanan) {
                    'lunas' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                    'pending' => 'bg-brand-yellow/20 text-brand-yellow border-brand-yellow/40',
                    'expired' => 'bg-white/10 text-text-muted border-white/20',
                    default => 'bg-seat-booked/20 text-red-300 border-seat-booked/40',
                };
            @endphp
            <div class="bg-navy-elevated border border-white/10 rounded-2xl p-4 md:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-sm font-bold tracking-wider text-white">{{ $pesanan->kode_booking }}</span>
                        <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded-full border {{ $badgeClasses }}">
                            {{ $pesanan->status_pesanan }}
                        </span>
                    </div>
                    <p class="text-sm font-bold text-brand-yellow">
                        {{ $pesanan->jadwalKeberangkatan->pulau->dermaga_asal }} &rarr; {{ $pesanan->jadwalKeberangkatan->pulau->nama_pulau }}
                    </p>
                    <p class="text-xs text-text-muted">
                        {{ $pesanan->jadwalKeberangkatan->kapal->nama_kapal }} &bull;
                        {{ $pesanan->jadwalKeberangkatan->tanggal_berangkat->format('d M Y') }} {{ substr($pesanan->jadwalKeberangkatan->jam_berangkat, 0, 5) }} WIB &bull;
                        {{ $pesanan->jumlah_penumpang }} penumpang
                    </p>
                    @if($pesanan->status_pesanan === 'pending')
                        <p class="text-xs text-brand-yellow/90">
                            Batas bayar: <span class="font-mono font-semibold">{{ $pesanan->batas_bayar->format('d M Y H:i') }} WIB</span>
                        </p>
                    @endif
                </div>

                <div class="flex md:flex-col items-center md:items-end justify-between gap-2 pt-3 md:pt-0 border-t md:border-t-0 border-white/10">
                    <p class="text-lg font-extrabold text-white tabular-nums">
                        Rp {{ number_format((float) $pesanan->total_bayar, 0, ',', '.') }}
                    </p>
                    <div class="flex gap-2">
                        @if($pesanan->status_pesanan === 'pending')
                            <a href="{{ route('payment.show', $pesanan->kode_booking) }}" class="bg-brand-yellow text-navy font-bold text-xs uppercase px-4 py-2 rounded-xl hover:bg-brand-hover transition">
                                Bayar Sekarang
                            </a>
                        @elseif($pesanan->status_pesanan === 'lunas' && $pesanan->eTicket)
                            <a href="{{ route('ticket.show', $pesanan->kode_booking) }}" class="bg-brand-yellow text-navy font-bold text-xs uppercase px-4 py-2 rounded-xl hover:bg-brand-hover transition">
                                Lihat E-Ticket
                            </a>
                        @else
                            <a href="{{ route('payment.show', $pesanan->kode_booking) }}" class="border border-white/20 text-white/80 font-semibold text-xs uppercase px-4 py-2 rounded-xl hover:bg-white/5 transition">
                                Detail
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-navy-elevated border border-white/10 rounded-2xl p-8 text-center">
                <p class="text-base font-bold text-white">Belum ada pesanan</p>
                <p class="text-xs text-text-muted mt-1">Cari jadwal kapal dan pesan tiket pertama Anda ke Pulau Seribu.</p>
                <a href="{{ route('jadwal.index') }}" class="inline-block mt-4 bg-brand-yellow text-navy font-bold text-xs uppercase px-5 py-2.5 rounded-xl">Cari Jadwal</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $pesananList->links() }}
    </div>
</div>
@endsection
