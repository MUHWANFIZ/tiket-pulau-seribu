@extends('layouts.app')

@section('title', 'E-Ticket '.$pemesanan->kode_booking)

@section('content')
<div class="max-w-lg mx-auto px-4 py-6">
    {{-- Header & Kode Pemesanan --}}
    <div class="text-center mb-5">
        <p class="text-xs uppercase tracking-widest text-brand-yellow font-bold">E-Ticket Resmi</p>
        <h1 class="font-mono text-2xl font-extrabold tracking-wider text-white mt-1">{{ $pemesanan->kode_booking }}</h1>
    </div>

    {{-- Kartu E-Ticket Putih Kontras Tinggi --}}
    <div class="bg-white text-navy rounded-3xl overflow-hidden shadow-2xl">
        <div class="bg-brand-yellow px-6 py-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-pulau-seribu.jpg') }}" alt="Logo Pulau Seribu" class="w-10 h-10 rounded-xl object-cover shadow-sm shrink-0">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-widest opacity-70">Rute Keberangkatan</p>
                    <p class="text-base font-extrabold uppercase">
                        {{ $pemesanan->jadwalKeberangkatan->pulau->dermaga_asal }} &rarr; {{ $pemesanan->jadwalKeberangkatan->pulau->nama_pulau }}
                    </p>
                </div>
            </div>
            <span class="text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full {{ $pemesanan->eTicket->status_checkin === 'sudah' ? 'bg-emerald-700 text-white' : 'bg-navy text-brand-yellow' }}">
                {{ $pemesanan->eTicket->status_checkin === 'sudah' ? 'Sudah Check-in' : 'Belum Check-in' }}
            </span>
        </div>

        <div class="p-6">
            {{-- QR Code Area --}}
            <div class="flex flex-col items-center justify-center py-4 border-b-2 border-dashed border-navy/15 mb-5">
                <div id="qrcode" class="p-3 bg-white rounded-xl border border-navy/10"></div>
                <p class="font-mono text-xs font-bold tracking-widest text-navy mt-3">{{ $pemesanan->eTicket->kode_qr }}</p>
                <p class="text-[11px] text-navy/60 mt-1">Tunjukkan QR Code ini kepada petugas saat boarding</p>
            </div>

            {{-- Detail Perjalanan --}}
            <div class="grid grid-cols-2 gap-3 text-xs mb-5">
                <div>
                    <p class="text-navy/50 uppercase font-bold text-[10px]">Kapal</p>
                    <p class="font-bold">{{ $pemesanan->jadwalKeberangkatan->kapal->nama_kapal }}</p>
                </div>
                <div>
                    <p class="text-navy/50 uppercase font-bold text-[10px]">Tanggal</p>
                    <p class="font-bold">{{ $pemesanan->jadwalKeberangkatan->tanggal_berangkat->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-navy/50 uppercase font-bold text-[10px]">Jam Berangkat</p>
                    <p class="font-bold">{{ substr($pemesanan->jadwalKeberangkatan->jam_berangkat, 0, 5) }} WIB</p>
                </div>
                <div>
                    <p class="text-navy/50 uppercase font-bold text-[10px]">Jumlah Penumpang</p>
                    <p class="font-bold">{{ $pemesanan->jumlah_penumpang }} orang</p>
                </div>
            </div>

            {{-- Daftar Penumpang --}}
            <div>
                <p class="text-navy/50 uppercase font-bold text-[10px] mb-2">Daftar Penumpang</p>
                <div class="divide-y divide-navy/10 border border-navy/10 rounded-xl overflow-hidden">
                    @foreach($pemesanan->detailPenumpang as $penumpang)
                        <div class="px-3.5 py-2.5 flex items-center justify-between text-xs bg-navy/[0.02]">
                            <div>
                                <p class="font-bold">{{ $penumpang->nama_penumpang }} ({{ $penumpang->jenis_kelamin }})</p>
                                <p class="font-mono text-[11px] text-navy/60">{{ $penumpang->nik }}</p>
                            </div>
                            <span class="font-mono font-bold bg-brand-yellow px-2 py-0.5 rounded text-[11px]">
                                {{ $penumpang->nomor_kursi ?: '-' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 flex gap-3 print:hidden">
        <button type="button" onclick="window.print()"
            class="flex-1 bg-brand-yellow text-navy font-bold uppercase text-xs tracking-wide rounded-xl py-3 px-4 hover:bg-brand-hover transition cursor-pointer">
            Cetak / Simpan PDF
        </button>
        <a href="{{ route('booking.index') }}"
            class="border border-white/20 text-white font-bold uppercase text-xs tracking-wide rounded-xl py-3 px-4 hover:bg-white/5 transition">
            Kembali
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    new QRCode(document.getElementById('qrcode'), {
        text: @json($pemesanan->eTicket->kode_qr),
        width: 200,
        height: 200,
        colorDark: '#060B18',
        colorLight: '#FFFFFF',
        correctLevel: QRCode.CorrectLevel.H,
    });
</script>
@endpush
