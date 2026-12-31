@extends('layouts.app')

@section('title', 'Denah Kursi Kapal')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Denah Kursi Kapal</h1>
            <p class="text-xs text-text-muted mt-0.5">
                {{ $jadwal->kapal->nama_kapal }} &bull; Pilih maksimal <span id="max-seats" class="text-brand-yellow font-bold">{{ $jumlahPenumpang }}</span> kursi
            </p>
        </div>
        <a href="{{ route('booking.checkout', ['jadwal' => $jadwal->id_jadwal, 'jumlah_penumpang' => $jumlahPenumpang]) }}" class="text-xs font-semibold text-white/80 hover:text-brand-yellow">
            &larr; Kembali
        </a>
    </div>

    {{-- Legenda Warna --}}
    <div class="flex flex-wrap gap-4 mb-4 text-xs font-semibold">
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 rounded bg-brand-yellow border border-navy/20 inline-block"></span>
            <span class="text-white">Tersedia</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 rounded bg-seat-booked inline-block"></span>
            <span class="text-white">Sudah Terisi / Dikunci</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 rounded bg-navy border-2 border-brand-yellow inline-block"></span>
            <span class="text-white">Sedang Dipilih</span>
        </div>
    </div>

    {{-- Container Putih Denah Kursi --}}
    @php
        $totalSeats = min($jadwal->kapal->kapasitas_maks, 40);
        $rows = (int) ceil($totalSeats / 4);
        $cols = ['A', 'B', 'C', 'D'];
    @endphp
    <div class="bg-white text-navy rounded-2xl p-5 md:p-6 shadow-xl">
        <div class="flex justify-end mb-6">
            <span class="inline-block bg-navy text-brand-yellow font-extrabold text-xs uppercase tracking-widest px-4 py-2 rounded-lg">
                Nakhoda
            </span>
        </div>

        <div class="space-y-3 max-w-sm mx-auto" id="seat-grid">
            @for($r = 1; $r <= $rows; $r++)
                <div class="grid grid-cols-5 gap-2 items-center">
                    @foreach(['A', 'B'] as $col)
                        @php
                            $seatCode = $col.$r;
                            $isBooked = in_array($seatCode, $kursiTerisi, true);
                        @endphp
                        <button type="button"
                            data-seat="{{ $seatCode }}"
                            @disabled($isBooked)
                            class="seat-btn h-11 rounded-lg font-mono text-xs font-bold transition
                                {{ $isBooked ? 'bg-seat-booked text-white cursor-not-allowed opacity-90' : 'bg-brand-yellow text-navy hover:bg-brand-hover cursor-pointer' }}">
                            {{ $seatCode }}
                        </button>
                    @endforeach

                    <div class="text-center text-[11px] font-bold text-navy/40">{{ $r }}</div>

                    @foreach(['C', 'D'] as $col)
                        @php
                            $seatCode = $col.$r;
                            $isBooked = in_array($seatCode, $kursiTerisi, true);
                        @endphp
                        <button type="button"
                            data-seat="{{ $seatCode }}"
                            @disabled($isBooked)
                            class="seat-btn h-11 rounded-lg font-mono text-xs font-bold transition
                                {{ $isBooked ? 'bg-seat-booked text-white cursor-not-allowed opacity-90' : 'bg-brand-yellow text-navy hover:bg-brand-hover cursor-pointer' }}">
                            {{ $seatCode }}
                        </button>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <div class="mt-5 flex flex-col sm:flex-row items-center justify-between gap-3 bg-navy-elevated border border-white/10 rounded-2xl p-4">
        <div class="text-xs text-text-muted">
            Kursi dipilih: <span id="selected-label" class="font-mono font-bold text-brand-yellow">Belum ada</span>
        </div>
        <button type="button" id="apply-seats-btn"
            class="w-full sm:w-auto bg-brand-yellow text-navy font-bold uppercase text-xs tracking-wide rounded-xl py-3 px-6 hover:bg-brand-hover transition cursor-pointer">
            Gunakan Kursi &amp; Lanjut Checkout
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const maxSeats = {{ (int) $jumlahPenumpang }};
    const selected = new Set();
    const labelEl = document.getElementById('selected-label');

    function updateLabel() {
        labelEl.textContent = selected.size > 0 ? Array.from(selected).join(', ') : 'Belum ada';
    }

    document.querySelectorAll('.seat-btn:not([disabled])').forEach((btn) => {
        btn.addEventListener('click', () => {
            const seat = btn.dataset.seat;
            if (selected.has(seat)) {
                selected.delete(seat);
                btn.classList.remove('bg-navy', 'text-brand-yellow', 'ring-2', 'ring-brand-yellow');
                btn.classList.add('bg-brand-yellow', 'text-navy');
            } else {
                if (selected.size >= maxSeats) {
                    alert(`Anda hanya dapat memilih maksimal ${maxSeats} kursi.`);
                    return;
                }
                selected.add(seat);
                btn.classList.remove('bg-brand-yellow', 'text-navy');
                btn.classList.add('bg-navy', 'text-brand-yellow', 'ring-2', 'ring-brand-yellow');
            }
            updateLabel();
        });
    });

    document.getElementById('apply-seats-btn').addEventListener('click', () => {
        const params = new URLSearchParams({
            jumlah_penumpang: maxSeats,
            seats: Array.from(selected).join(','),
        });
        window.location.href = `{{ route('booking.checkout', $jadwal) }}?${params.toString()}`;
    });
</script>
@endpush
