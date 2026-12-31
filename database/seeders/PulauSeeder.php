<?php

namespace Database\Seeders;

use App\Models\Pulau;
use Illuminate\Database\Seeder;

class PulauSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarPulau = [
            // Dermaga Kali Adem (Muara Angke)
            [
                'nama_pulau' => 'Pulau Tidung',
                'slug' => 'pulau-tidung',
                'dermaga_asal' => 'Kali Adem',
                'deskripsi' => 'Destinasi favorit dengan ikon Jembatan Cinta, wisata snorkeling, dan pantai pasir putih yang ramah keluarga.',
                'gambar' => 'images/pulau/tidung.jpg',
            ],
            [
                'nama_pulau' => 'Pulau Pramuka',
                'slug' => 'pulau-pramuka',
                'dermaga_asal' => 'Kali Adem',
                'deskripsi' => 'Pusat pemerintahan Kepulauan Seribu yang terkenal dengan penangkaran penyu sisik dan terumbu karang terjaga.',
                'gambar' => 'images/pulau/pramuka.jpg',
            ],
            [
                'nama_pulau' => 'Pulau Pari',
                'slug' => 'pulau-pari',
                'dermaga_asal' => 'Kali Adem',
                'deskripsi' => 'Terkenal dengan Pantai Pasir Perawan yang tenang, air laut jernih, dan wisata hutan mangrove.',
                'gambar' => 'images/pulau/pari.jpg',
            ],
            [
                'nama_pulau' => 'Pulau Harapan',
                'slug' => 'pulau-harapan',
                'dermaga_asal' => 'Kali Adem',
                'deskripsi' => 'Gerbang wisata island hopping menuju pulau-pulau tak berpenghuni dengan spot snorkeling terbaik.',
                'gambar' => 'images/pulau/harapan.jpg',
            ],
            // Dermaga Marina Ancol
            [
                'nama_pulau' => 'Pulau Tidung',
                'slug' => 'pulau-tidung-marina',
                'dermaga_asal' => 'Marina Ancol',
                'deskripsi' => 'Keberangkatan speedboat cepat dari Marina Ancol langsung menuju Pulau Tidung dan Jembatan Cinta.',
                'gambar' => 'images/pulau/tidung.jpg',
            ],
            [
                'nama_pulau' => 'Pulau Pramuka',
                'slug' => 'pulau-pramuka-marina',
                'dermaga_asal' => 'Marina Ancol',
                'deskripsi' => 'Keberangkatan speedboat cepat dari Marina Ancol menuju Pulau Pramuka dan kawasan konservasi.',
                'gambar' => 'images/pulau/pramuka.jpg',
            ],
            [
                'nama_pulau' => 'Pulau Pari',
                'slug' => 'pulau-pari-marina',
                'dermaga_asal' => 'Marina Ancol',
                'deskripsi' => 'Keberangkatan speedboat cepat dari Marina Ancol menuju Pantai Pasir Perawan, Pulau Pari.',
                'gambar' => 'images/pulau/pari.jpg',
            ],
            [
                'nama_pulau' => 'Pulau Harapan',
                'slug' => 'pulau-harapan-marina',
                'dermaga_asal' => 'Marina Ancol',
                'deskripsi' => 'Keberangkatan speedboat cepat dari Marina Ancol menuju Pulau Harapan untuk wisata island hopping.',
                'gambar' => 'images/pulau/harapan.jpg',
            ],
        ];

        foreach ($daftarPulau as $pulau) {
            Pulau::updateOrCreate(
                ['slug' => $pulau['slug']],
                $pulau
            );
        }
    }
}
