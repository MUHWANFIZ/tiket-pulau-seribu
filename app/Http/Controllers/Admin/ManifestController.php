<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPenumpang;
use App\Models\JadwalKeberangkatan;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManifestController extends Controller
{
    public function show(JadwalKeberangkatan $jadwal): View
    {
        $jadwal->load(['pulau', 'kapal']);

        $penumpangList = $this->getPenumpangLunas($jadwal);

        $totalPenumpang = $penumpangList->count();
        $sudahCheckin = $penumpangList->filter(
            fn (DetailPenumpang $p) => $p->pemesanan->eTicket?->status_checkin === 'sudah'
        )->count();
        $belumCheckin = $totalPenumpang - $sudahCheckin;

        return view('admin.manifest.show', compact(
            'jadwal',
            'penumpangList',
            'totalPenumpang',
            'sudahCheckin',
            'belumCheckin',
        ));
    }

    public function exportCsv(JadwalKeberangkatan $jadwal): StreamedResponse|Response
    {
        $jadwal->load(['pulau', 'kapal']);
        $penumpangList = $this->getPenumpangLunas($jadwal);

        $filename = 'manifest-'.$jadwal->id_jadwal.'-'.$jadwal->tanggal_berangkat->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($penumpangList): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'No',
                'Kode Booking',
                'NIK',
                'Nama Penumpang',
                'Jenis Kelamin',
                'Nomor Kursi',
                'Status Check-in',
                'Waktu Check-in',
            ]);

            foreach ($penumpangList as $index => $detail) {
                $ticket = $detail->pemesanan->eTicket;

                fputcsv($handle, [
                    $index + 1,
                    $detail->pemesanan->kode_booking,
                    $detail->nik,
                    $detail->nama_penumpang,
                    $detail->jenis_kelamin,
                    $detail->nomor_kursi ?? '-',
                    $ticket?->status_checkin === 'sudah' ? 'Sudah Check-in' : 'Belum Check-in',
                    $ticket?->waktu_checkin?->format('Y-m-d H:i:s') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return Collection<int, DetailPenumpang>
     */
    private function getPenumpangLunas(JadwalKeberangkatan $jadwal): Collection
    {
        return DetailPenumpang::query()
            ->with(['pemesanan.eTicket', 'pemesanan.user'])
            ->whereHas('pemesanan', function ($q) use ($jadwal) {
                $q->where('id_jadwal', $jadwal->id_jadwal)
                    ->where('status_pesanan', 'lunas');
            })
            ->orderBy('id_pemesanan')
            ->orderBy('id_detail')
            ->get();
    }
}
