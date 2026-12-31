<?php

namespace Database\Seeders;

use App\Models\JadwalKeberangkatan;
use App\Models\Kapal;
use App\Models\Pulau;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JadwalKeberangkatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pulauList = Pulau::all()->keyBy('slug');
        $kapalList = Kapal::all()->keyBy('nama_kapal');

        $templateJadwal = [
            // Kali Adem
            ['slug' => 'pulau-tidung', 'kapal' => 'KM Lumba-Lumba', 'jam' => '07:00:00', 'harga' => 75000],
            ['slug' => 'pulau-pramuka', 'kapal' => 'KM Lumba-Lumba', 'jam' => '08:00:00', 'harga' => 80000],
            ['slug' => 'pulau-pari', 'kapal' => 'KM Sinar Laut', 'jam' => '07:30:00', 'harga' => 65000],
            ['slug' => 'pulau-harapan', 'kapal' => 'KM Sinar Laut', 'jam' => '08:30:00', 'harga' => 95000],
            // Marina Ancol
            ['slug' => 'pulau-tidung-marina', 'kapal' => 'KM Express Bahari 1', 'jam' => '08:00:00', 'harga' => 175000],
            ['slug' => 'pulau-pramuka-marina', 'kapal' => 'KM Express Bahari 1', 'jam' => '08:30:00', 'harga' => 195000],
            ['slug' => 'pulau-pari-marina', 'kapal' => 'KM Express Bahari 2', 'jam' => '08:00:00', 'harga' => 165000],
            ['slug' => 'pulau-harapan-marina', 'kapal' => 'KM Express Bahari 2', 'jam' => '08:30:00', 'harga' => 235000],
        ];

        $today = Carbon::today();

        for ($day = 0; $day < 7; $day++) {
            $tanggal = $today->copy()->addDays($day)->toDateString();

            foreach ($templateJadwal as $item) {
                $pulau = $pulauList->get($item['slug']);
                $kapal = $kapalList->get($item['kapal']);

                if (! $pulau || ! $kapal) {
                    continue;
                }

                JadwalKeberangkatan::firstOrCreate(
                    [
                        'id_pulau' => $pulau->id_pulau,
                        'id_kapal' => $kapal->id_kapal,
                        'tanggal_berangkat' => $tanggal,
                        'jam_berangkat' => $item['jam'],
                    ],
                    [
                        'harga_tiket' => $item['harga'],
                        'sisa_kuota' => $kapal->kapasitas_maks,
                        'status_jadwal' => 'tersedia',
                    ]
                );
            }
        }
    }
}
