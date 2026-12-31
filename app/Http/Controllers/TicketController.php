<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(Request $request, string $kodeBooking): View
    {
        $pemesanan = Pemesanan::query()
            ->with(['user', 'jadwalKeberangkatan.pulau', 'jadwalKeberangkatan.kapal', 'detailPenumpang', 'eTicket'])
            ->where('kode_booking', $kodeBooking)
            ->firstOrFail();

        $user = $request->user();
        if (! $user->isAdmin() && ! $user->isPengelola() && $pemesanan->id_user !== $user->id_user) {
            abort(403, 'Anda tidak memiliki akses ke e-ticket ini.');
        }

        if ($pemesanan->status_pesanan !== 'lunas' || ! $pemesanan->eTicket) {
            abort(404, 'E-ticket belum tersedia karena pesanan belum lunas.');
        }

        return view('ticket.show', compact('pemesanan'));
    }
}
