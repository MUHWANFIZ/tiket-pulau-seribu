<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckinController extends Controller
{
    public function index(): View
    {
        return view('admin.checkin.index');
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_qr' => ['required', 'string', 'max:64'],
        ]);

        $result = DB::transaction(function () use ($validated): array {
            $ticket = ETicket::query()
                ->with([
                    'pemesanan.user',
                    'pemesanan.detailPenumpang',
                    'pemesanan.jadwalKeberangkatan.pulau',
                    'pemesanan.jadwalKeberangkatan.kapal',
                ])
                ->where('kode_qr', $validated['kode_qr'])
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return [
                    'http_status' => 404,
                    'payload' => [
                        'valid' => false,
                        'message' => 'E-ticket tidak ditemukan.',
                    ],
                ];
            }

            $pemesanan = $ticket->pemesanan;
            $jadwal = $pemesanan?->jadwalKeberangkatan;

            if (! $pemesanan || $pemesanan->status_pesanan !== 'lunas') {
                return [
                    'http_status' => 422,
                    'payload' => [
                        'valid' => false,
                        'message' => 'Pesanan belum lunas atau tidak valid.',
                    ],
                ];
            }

            if (! $jadwal || $jadwal->status_jadwal === 'batal') {
                return [
                    'http_status' => 422,
                    'payload' => [
                        'valid' => false,
                        'message' => 'Jadwal keberangkatan telah dibatalkan.',
                    ],
                ];
            }

            if ($ticket->status_checkin === 'sudah') {
                return [
                    'http_status' => 409,
                    'payload' => [
                        'valid' => false,
                        'message' => 'Tiket sudah pernah digunakan untuk check-in pada '.$ticket->waktu_checkin?->format('d/m/Y H:i').'.',
                        'kode_booking' => $pemesanan->kode_booking,
                        'waktu_checkin' => $ticket->waktu_checkin?->toIso8601String(),
                    ],
                ];
            }

            $ticket->update([
                'status_checkin' => 'sudah',
                'waktu_checkin' => now(),
            ]);

            return [
                'http_status' => 200,
                'payload' => [
                    'valid' => true,
                    'message' => 'Check-in berhasil.',
                    'kode_booking' => $pemesanan->kode_booking,
                    'kode_qr' => $ticket->kode_qr,
                    'waktu_checkin' => $ticket->waktu_checkin?->toIso8601String(),
                    'rute' => $jadwal->pulau->dermaga_asal.' → '.$jadwal->pulau->nama_pulau,
                    'kapal' => $jadwal->kapal->nama_kapal,
                    'tanggal_berangkat' => $jadwal->tanggal_berangkat->format('Y-m-d'),
                    'jam_berangkat' => $jadwal->jam_berangkat,
                    'jumlah_penumpang' => $pemesanan->jumlah_penumpang,
                    'penumpang' => $pemesanan->detailPenumpang->map(fn ($p) => [
                        'nama_penumpang' => $p->nama_penumpang,
                        'nik' => $p->nik,
                        'jenis_kelamin' => $p->jenis_kelamin,
                        'nomor_kursi' => $p->nomor_kursi,
                    ])->values(),
                ],
            ];
        });

        return response()->json($result['payload'], $result['http_status']);
    }
}
