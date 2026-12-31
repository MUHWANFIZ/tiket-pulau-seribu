@extends('layouts.app')

@section('title', 'Scanner Check-in QR')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Check-in QR Code</h1>
            <p class="text-xs text-text-muted mt-0.5">Pindai E-Ticket wisatawan atau masukkan kode QR secara manual</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-white/80 hover:text-brand-yellow">&larr; Dashboard</a>
    </div>

    {{-- Area Scanner Kamera --}}
    <div class="bg-white text-navy rounded-2xl p-4 shadow-xl mb-5">
        <div id="reader" class="w-full rounded-xl overflow-hidden"></div>
    </div>

    {{-- Fallback Input Manual --}}
    <form id="manual-form" class="bg-navy-elevated border border-brand-yellow/50 rounded-2xl p-4 flex flex-col sm:flex-row gap-3 mb-5">
        <input id="manual-qr" type="text" placeholder="Masukkan kode QR (cth: QR-XXXXXXXXXXXX)"
            class="flex-1 rounded-xl bg-navy border border-brand-yellow/50 px-4 py-3 text-sm font-mono uppercase text-white placeholder:text-text-muted focus:outline-none focus:border-brand-yellow">
        <button type="submit" class="bg-brand-yellow text-navy font-bold uppercase text-xs tracking-wide px-6 py-3 rounded-xl hover:bg-brand-hover transition cursor-pointer">
            Validasi
        </button>
    </form>

    {{-- Hasil Verifikasi --}}
    <div id="result-box" class="hidden rounded-2xl p-5 border"></div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" crossorigin="anonymous"></script>
<script>
    const resultBox = document.getElementById('result-box');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let isSubmitting = false;

    async function verifyQr(kodeQr) {
        if (!kodeQr || isSubmitting) return;
        isSubmitting = true;

        try {
            const response = await fetch('{{ route('admin.checkin.verify') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ kode_qr: kodeQr.trim() }),
            });

            const data = await response.json();
            resultBox.classList.remove('hidden', 'bg-emerald-950/60', 'border-emerald-400', 'bg-red-950/60', 'border-seat-booked');

            if (response.ok && data.valid) {
                resultBox.classList.add('bg-emerald-950/60', 'border-emerald-400');
                const passengers = (data.penumpang || [])
                    .map(p => `<li class="text-xs text-white/90">${p.nama_penumpang} (${p.jenis_kelamin}) &bull; Kursi: <strong>${p.nomor_kursi || '-'}</strong></li>`)
                    .join('');
                resultBox.innerHTML = `
                    <p class="text-base font-extrabold uppercase text-emerald-300">Check-in Berhasil</p>
                    <p class="font-mono text-sm text-white mt-1">${data.kode_booking}</p>
                    <p class="text-xs text-white/80 mt-1">${data.rute} &bull; ${data.kapal} (${data.tanggal_berangkat} ${data.jam_berangkat.slice(0, 5)})</p>
                    <ul class="mt-3 list-disc list-inside space-y-1">${passengers}</ul>
                `;
            } else {
                resultBox.classList.add('bg-red-950/60', 'border-seat-booked');
                resultBox.innerHTML = `
                    <p class="text-base font-extrabold uppercase text-red-300">Check-in Ditolak (${response.status})</p>
                    <p class="text-sm text-white mt-1">${data.message || 'Tiket tidak valid.'}</p>
                `;
            }
        } catch (err) {
            resultBox.classList.remove('hidden');
            resultBox.classList.add('bg-red-950/60', 'border-seat-booked');
            resultBox.innerHTML = `<p class="text-sm text-red-200">Gagal menghubungi server.</p>`;
        } finally {
            setTimeout(() => { isSubmitting = false; }, 1200);
        }
    }

    document.getElementById('manual-form').addEventListener('submit', (e) => {
        e.preventDefault();
        verifyQr(document.getElementById('manual-qr').value);
    });

    if (typeof Html5QrcodeScanner !== 'undefined') {
        const scanner = new Html5QrcodeScanner('reader', { fps: 10, qrbox: 240 }, false);
        scanner.render((decodedText) => {
            document.getElementById('manual-qr').value = decodedText;
            verifyQr(decodedText);
        });
    }
</script>
@endpush
