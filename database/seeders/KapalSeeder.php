<?php

namespace Database\Seeders;

use App\Models\Kapal;
use Illuminate\Database\Seeder;

class KapalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarKapal = [
            [
                'nama_kapal' => 'KM Express Bahari 1',
                'jenis_kapal' => 'Speedboat',
                'kapasitas_maks' => 60,
            ],
            [
                'nama_kapal' => 'KM Express Bahari 2',
                'jenis_kapal' => 'Speedboat',
                'kapasitas_maks' => 40,
            ],
            [
                'nama_kapal' => 'KM Lumba-Lumba',
                'jenis_kapal' => 'Kapal Feri',
                'kapasitas_maks' => 120,
            ],
            [
                'nama_kapal' => 'KM Sinar Laut',
                'jenis_kapal' => 'Kapal Kayu Tradisional',
                'kapasitas_maks' => 80,
            ],
        ];

        foreach ($daftarKapal as $kapal) {
            Kapal::updateOrCreate(
                ['nama_kapal' => $kapal['nama_kapal']],
                $kapal
            );
        }
    }
}
