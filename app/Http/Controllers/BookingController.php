<?php

namespace App\Http\Controllers;

use App\Models\DetailPenumpang;
use App\Models\JadwalKeberangkatan;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $pesananList = Pemesanan::query()
            ->with(['jadwalKeberangkatan.pulau', 'jadwalKeberangkatan.kapal', 'eTicket', 'pembayaran'])
            ->where('id_user', $request->user()->id_user)
            ->latest()
            ->paginate(10);

        return view('booking.index', compact('pesananList'));
    }

    public function checkout(Request $request, JadwalKeberangkatan $jadwal): View|RedirectResponse
    {
        $jadwal->load(['pulau', 'kapal']);

        $jumlahPenumpang = max(1, (int) $request->input('jumlah_penumpang', 1));

        if ($jadwal->status_jadwal !== 'tersedia' || $jadwal->sisa_kuota < $jumlahPenumpang) {
            return redirect()
                ->route('jadwal.index')
                ->withErrors(['jadwal' => 'Maaf, kuota jadwal ini tidak mencukupi atau sudah tidak tersedia.']);
        }

        $kursiTerisi = $this->getKursiTerisi($jadwal->id_jadwal);

        return view('booking.checkout', compact('jadwal', 'jumlahPenumpang', 'kursiTerisi'));
    }

    public function seats(Request $request, JadwalKeberangkatan $jadwal): View
    {
        $jadwal->load(['pulau', 'kapal']);

        $kursiTerisi = $this->getKursiTerisi($jadwal->id_jadwal);
        $jumlahPenumpang = max(1, (int) $request->input('jumlah_penumpang', 1));

        return view('booking.seats', compact('jadwal', 'kursiTerisi', 'jumlahPenumpang'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_jadwal' => ['required', 'integer', 'exists:jadwal_keberangkatan,id_jadwal'],
            'penumpang' => ['required', 'array', 'min:1'],
            'penumpang.*.nik' => ['required', 'digits:16'],
            'penumpang.*.nama_penumpang' => ['required', 'string', 'max:100'],
            'penumpang.*.jenis_kelamin' => ['required', 'in:L,P'],
            'penumpang.*.nomor_kursi' => ['nullable', 'string', 'max:10'],
        ]);

        $jumlahPenumpang = count($validated['penumpang']);
        $kursiDipilih = array_values(array_filter(array_column($validated['penumpang'], 'nomor_kursi')));

        if (count($kursiDipilih) !== count(array_unique($kursiDipilih))) {
            return back()
                ->withErrors(['penumpang' => 'Nomor kursi antar penumpang tidak boleh sama.'])
                ->withInput();
        }

        $pemesanan = DB::transaction(function () use ($request, $validated, $jumlahPenumpang, $kursiDipilih): ?Pemesanan {
            $jadwal = JadwalKeberangkatan::query()
                ->where('id_jadwal', $validated['id_jadwal'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($jadwal->status_jadwal !== 'tersedia' || $jadwal->sisa_kuota < $jumlahPenumpang) {
                return null;
            }

            if ($kursiDipilih !== []) {
                $kursiBentrok = DetailPenumpang::query()
                    ->whereIn('nomor_kursi', $kursiDipilih)
                    ->whereHas('pemesanan', function ($q) use ($jadwal) {
                        $q->where('id_jadwal', $jadwal->id_jadwal)
                            ->whereIn('status_pesanan', ['pending', 'lunas']);
                    })
                    ->exists();

                if ($kursiBentrok) {
                    abort(409, 'Salah satu kursi yang dipilih sudah dipesan penumpang lain.');
                }
            }

            $jadwal->sisa_kuota -= $jumlahPenumpang;
            if ($jadwal->sisa_kuota === 0) {
                $jadwal->status_jadwal = 'penuh';
            }
            $jadwal->save();

            $kodeBooking = 'BK-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));

            $pemesanan = Pemesanan::create([
                'kode_booking' => $kodeBooking,
                'id_user' => $request->user()->id_user,
                'id_jadwal' => $jadwal->id_jadwal,
                'jumlah_penumpang' => $jumlahPenumpang,
                'total_bayar' => $jadwal->harga_tiket * $jumlahPenumpang,
                'status_pesanan' => 'pending',
                'batas_bayar' => now()->addMinutes(15),
            ]);

            foreach ($validated['penumpang'] as $penumpang) {
                $pemesanan->detailPenumpang()->create([
                    'nik' => $penumpang['nik'],
                    'nama_penumpang' => $penumpang['nama_penumpang'],
                    'jenis_kelamin' => $penumpang['jenis_kelamin'],
                    'nomor_kursi' => $penumpang['nomor_kursi'] ?? null,
                ]);
            }

            return $pemesanan;
        });

        if (! $pemesanan) {
            return back()
                ->withErrors(['id_jadwal' => 'Kuota jadwal sudah habis atau tidak mencukupi.'])
                ->withInput();
        }

        return redirect()->route('payment.show', $pemesanan->kode_booking);
    }

    /**
     * @return array<int, string>
     */
    private function getKursiTerisi(int $idJadwal): array
    {
        return DetailPenumpang::query()
            ->whereNotNull('nomor_kursi')
            ->whereHas('pemesanan', function ($q) use ($idJadwal) {
                $q->where('id_jadwal', $idJadwal)
                    ->whereIn('status_pesanan', ['pending', 'lunas']);
            })
            ->pluck('nomor_kursi')
            ->all();
    }
}
