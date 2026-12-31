@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    {{-- Header Kuning --}}
    <div class="bg-brand-yellow text-navy rounded-2xl p-4 mb-5 flex items-center justify-between">
        <div>
            <h1 class="text-lg font-extrabold uppercase tracking-wide">Pembayaran</h1>
            <p class="font-mono text-xs font-bold">{{ $pemesanan->kode_booking }}</p>
        </div>
        <span class="text-xs font-extrabold uppercase bg-navy text-brand-yellow px-3 py-1 rounded-full">
            {{ $pemesanan->status_pesanan }}
        </span>
    </div>

    {{-- Ringkasan Total --}}
    <div class="text-center py-5 mb-5 bg-navy-elevated border border-white/10 rounded-2xl">
        <p class="text-xs uppercase tracking-wider text-text-muted">Total Pembayaran Anda</p>
        <p class="text-3xl font-extrabold text-white tabular-nums mt-1">
            Rp {{ number_format((float) $pemesanan->total_bayar, 0, ',', '.') }}
        </p>
        <p class="text-xs text-text-muted mt-2">
            {{ $pemesanan->jadwalKeberangkatan->pulau->dermaga_asal }} &rarr; {{ $pemesanan->jadwalKeberangkatan->pulau->nama_pulau }}
            &bull; {{ $pemesanan->jumlah_penumpang }} penumpang
        </p>
        @if($pemesanan->status_pesanan === 'pending')
            <p class="text-xs text-brand-yellow font-semibold mt-2">
                Selesaikan sebelum <span class="font-mono">{{ $pemesanan->batas_bayar->format('d M Y H:i') }} WIB</span>
            </p>
        @endif
    </div>

    @if($pemesanan->status_pesanan === 'lunas' && $pemesanan->eTicket)
        <div class="bg-white text-navy rounded-2xl p-6 text-center shadow-xl">
            <p class="text-lg font-extrabold uppercase text-emerald-700">Pembayaran Berhasil!</p>
            <p class="text-sm text-navy/70 mt-1">E-Ticket QR Code Anda sudah terbit dan siap digunakan di dermaga.</p>
            <a href="{{ route('ticket.show', $pemesanan->kode_booking) }}"
                class="inline-block mt-5 bg-brand-yellow text-navy font-bold uppercase tracking-wide text-sm rounded-xl py-3 px-8 hover:bg-brand-hover transition">
                Lihat E-Ticket
            </a>
        </div>
    @elseif($pemesanan->status_pesanan === 'pending')
        @php
            $latestPayment = $pemesanan->pembayaran->sortByDesc('id_pembayaran')->first();
        @endphp

        @if($latestPayment)
            <div class="bg-white text-navy rounded-2xl p-5 mb-5 shadow-xl">
                <div class="flex items-center justify-between border-b border-navy/10 pb-3 mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wide">Instruksi Pembayaran</span>
                    <span class="text-xs font-bold uppercase bg-brand-yellow px-2.5 py-0.5 rounded">{{ $latestPayment->metode_pembayaran }}</span>
                </div>
                <p class="text-xs text-navy/70">Kode Transaksi / Virtual Account</p>
                <div class="flex items-center justify-between gap-2 bg-navy/5 rounded-xl px-4 py-3 mt-1">
                    <span id="va-number" class="font-mono text-base font-extrabold tracking-wider">
                        {{ $latestPayment->transaction_id_gateway }}
                    </span>
                    <button type="button" onclick="navigator.clipboard?.writeText(document.getElementById('va-number').textContent.trim()); this.textContent='DISALIN';"
                        class="text-xs font-bold uppercase bg-navy text-brand-yellow px-3 py-1.5 rounded-lg cursor-pointer">
                        Salin
                    </button>
                </div>
                <p class="text-[11px] text-navy/60 mt-3">
                    Setelah pembayaran terverifikasi oleh payment gateway, status berubah menjadi <strong>lunas</strong> dan E-Ticket terbit otomatis.
                </p>
            </div>
        @endif

        {{-- Daftar Kanal Pembayaran (Kartu Putih) --}}
        <form method="POST" action="{{ route('payment.process', $pemesanan->kode_booking) }}" class="bg-white text-navy rounded-2xl p-5 shadow-xl space-y-5">
            @csrf

            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-navy/70 mb-2">Virtual Account</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @php
                        $vaMethods = [
                            ['value' => 'BCA VA', 'label' => 'BCA', 'color' => 'text-[#0060AF]'],
                            ['value' => 'BNI VA', 'label' => 'BNI', 'color' => 'text-[#F15A22]'],
                            ['value' => 'BRI VA', 'label' => 'BRI', 'color' => 'text-[#00529C]'],
                            ['value' => 'Mandiri VA', 'label' => 'mandiri', 'color' => 'text-[#003D79]'],
                        ];
                    @endphp
                    @foreach($vaMethods as $item)
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="{{ $item['value'] }}" required class="peer sr-only">
                            <div class="border-2 border-navy/15 peer-checked:border-navy peer-checked:bg-brand-yellow rounded-xl py-3 px-2 text-center transition">
                                <span class="block text-sm font-black tracking-tight {{ $item['color'] }} peer-checked:text-navy">{{ $item['label'] }}</span>
                                <span class="block text-[10px] font-semibold text-navy/60 mt-0.5">Virtual Account</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-navy/70 mb-2">Instant Payment / E-Wallet</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @php
                        $ewalletMethods = [
                            ['value' => 'QRIS', 'label' => 'QRIS', 'sub' => 'Scan semua bank', 'color' => 'text-[#111827]'],
                            ['value' => 'GoPay', 'label' => 'gopay', 'sub' => 'E-Wallet', 'color' => 'text-[#00AED6]'],
                            ['value' => 'DANA', 'label' => 'DANA', 'sub' => 'E-Wallet', 'color' => 'text-[#118EEA]'],
                            ['value' => 'OVO', 'label' => 'OVO', 'sub' => 'E-Wallet', 'color' => 'text-[#4C3494]'],
                        ];
                    @endphp
                    @foreach($ewalletMethods as $item)
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="{{ $item['value'] }}" required class="peer sr-only">
                            <div class="border-2 border-navy/15 peer-checked:border-navy peer-checked:bg-brand-yellow rounded-xl py-3 px-2 text-center transition">
                                <span class="block text-sm font-black tracking-tight {{ $item['color'] }}">{{ $item['label'] }}</span>
                                <span class="block text-[10px] font-semibold text-navy/60 mt-0.5">{{ $item['sub'] }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-navy/70 mb-2">Gerai Retail</h2>
                <div class="grid grid-cols-2 gap-2">
                    @php
                        $retailMethods = [
                            ['value' => 'Alfamart', 'label' => 'Alfamart', 'color' => 'text-[#D71920]'],
                            ['value' => 'Indomaret', 'label' => 'Indomaret', 'color' => 'text-[#005BAA]'],
                        ];
                    @endphp
                    @foreach($retailMethods as $item)
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="{{ $item['value'] }}" required class="peer sr-only">
                            <div class="border-2 border-navy/15 peer-checked:border-navy peer-checked:bg-brand-yellow rounded-xl py-3 px-2 text-center transition">
                                <span class="block text-sm font-black tracking-tight {{ $item['color'] }}">{{ $item['label'] }}</span>
                                <span class="block text-[10px] font-semibold text-navy/60 mt-0.5">Bayar di kasir</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="w-full bg-brand-yellow text-navy font-extrabold uppercase tracking-wide text-sm rounded-xl py-3.5 px-6 hover:bg-brand-hover transition cursor-pointer">
                Lanjutkan Pembayaran
            </button>
        </form>
    @else
        <div class="bg-navy-elevated border border-white/10 rounded-2xl p-6 text-center">
            <p class="text-base font-bold text-white">Pesanan {{ strtoupper($pemesanan->status_pesanan) }}</p>
            <p class="text-xs text-text-muted mt-1">Pesanan ini sudah tidak aktif. Silakan buat pemesanan baru.</p>
            <a href="{{ route('jadwal.index') }}" class="inline-block mt-4 bg-brand-yellow text-navy font-bold text-xs uppercase px-5 py-2.5 rounded-xl">Cari Jadwal</a>
        </div>
    @endif
</div>
@endsection
