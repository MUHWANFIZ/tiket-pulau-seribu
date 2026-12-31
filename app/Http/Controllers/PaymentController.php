<?php

namespace App\Http\Controllers;

use App\Models\ETicket;
use App\Models\JadwalKeberangkatan;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Request $request, string $kodeBooking): View
    {
        $pemesanan = Pemesanan::query()
            ->with(['jadwalKeberangkatan.pulau', 'jadwalKeberangkatan.kapal', 'detailPenumpang', 'pembayaran', 'eTicket'])
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        $user = $request->user();
        if (! $user->isAdmin() && $pemesanan->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengakses pembayaran pesanan ini.');
        }

        return view('payment.show', compact('pemesanan'));
    }

    public function process(Request $request, string $kodeBooking): RedirectResponse
    {
        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:50'],
        ]);

        $pemesanan = Pemesanan::query()
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        if ($pemesanan->id_user !== $request->user()->id_user && ! $request->user()->isAdmin()) {
            abort(403);
        }

        if ($pemesanan->status_pesanan !== 'pending') {
            return redirect()
                ->route('payment.show', $kodeBooking)
                ->withErrors(['status' => 'Pesanan ini tidak lagi menunggu pembayaran.']);
        }

        Pembayaran::create([
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'transaction_id_gateway' => 'TX-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)),
            'status_bayar' => 'pending',
        ]);

        return redirect()
            ->route('payment.show', $kodeBooking)
            ->with('success', 'Metode pembayaran berhasil dipilih. Silakan selesaikan pembayaran sebelum batas waktu berakhir.');
    }

    public function webhook(Request $request): JsonResponse
    {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $transactionStatus = (string) $request->input('transaction_status');
        $transactionId = $request->input('transaction_id');
        $paymentType = (string) $request->input('payment_type', 'gateway');

        $serverKey = (string) config('services.midtrans.server_key', '');
        if ($serverKey !== '') {
            $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
            if (! hash_equals($expectedSignature, $signatureKey)) {
                return response()->json(['message' => 'Signature key tidak valid.'], 403);
            }
        }

        $result = DB::transaction(function () use ($orderId, $transactionStatus, $transactionId, $paymentType): array {
            $pemesanan = Pemesanan::query()
                ->where('kode_booking', $orderId)
                ->lockForUpdate()
                ->first();

            if (! $pemesanan) {
                return ['status' => 404, 'message' => 'Pesanan tidak ditemukan.'];
            }

            $allowedStatuses = ['pending', 'settlement', 'expire', 'cancel', 'deny', 'failure'];
            $statusBayar = in_array($transactionStatus, $allowedStatuses, true) ? $transactionStatus : 'pending';

            $pembayaran = Pembayaran::query()
                ->where('id_pemesanan', $pemesanan->id_pemesanan)
                ->latest('id_pembayaran')
                ->first();

            if ($pembayaran) {
                $pembayaran->update([
                    'metode_pembayaran' => $paymentType ?: $pembayaran->metode_pembayaran,
                    'transaction_id_gateway' => $transactionId ?: $pembayaran->transaction_id_gateway,
                    'status_bayar' => $statusBayar,
                    'waktu_bayar' => $statusBayar === 'settlement' ? now() : $pembayaran->waktu_bayar,
                ]);
            } else {
                Pembayaran::create([
                    'id_pemesanan' => $pemesanan->id_pemesanan,
                    'metode_pembayaran' => $paymentType,
                    'transaction_id_gateway' => $transactionId,
                    'status_bayar' => $statusBayar,
                    'waktu_bayar' => $statusBayar === 'settlement' ? now() : null,
                ]);
            }

            if ($statusBayar === 'settlement' && $pemesanan->status_pesanan !== 'lunas') {
                $pemesanan->update(['status_pesanan' => 'lunas']);

                ETicket::firstOrCreate(
                    ['id_pemesanan' => $pemesanan->id_pemesanan],
                    [
                        'kode_qr' => 'QR-'.Str::upper(Str::random(16)),
                        'status_checkin' => 'belum',
                    ]
                );
            } elseif (in_array($statusBayar, ['expire', 'cancel', 'deny', 'failure'], true) && $pemesanan->status_pesanan === 'pending') {
                $newOrderStatus = $statusBayar === 'expire' ? 'expired' : 'batal';
                $pemesanan->update(['status_pesanan' => $newOrderStatus]);

                $jadwal = JadwalKeberangkatan::query()
                    ->where('id_jadwal', $pemesanan->id_jadwal)
                    ->lockForUpdate()
                    ->first();

                if ($jadwal) {
                    $jadwal->sisa_kuota += $pemesanan->jumlah_penumpang;
                    if ($jadwal->status_jadwal === 'penuh' && $jadwal->sisa_kuota > 0) {
                        $jadwal->status_jadwal = 'tersedia';
                    }
                    $jadwal->save();
                }
            }

            return ['status' => 200, 'message' => 'Webhook diproses.'];
        });

        return response()->json(['message' => $result['message']], $result['status']);
    }
}
