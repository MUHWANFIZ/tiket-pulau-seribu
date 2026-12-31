<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'id_pulau',
    'id_kapal',
    'tanggal_berangkat',
    'jam_berangkat',
    'harga_tiket',
    'sisa_kuota',
    'status_jadwal',
])]
class JadwalKeberangkatan extends Model
{
    use HasFactory;

    protected $table = 'jadwal_keberangkatan';

    protected $primaryKey = 'id_jadwal';

    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'harga_tiket' => 'decimal:2',
            'sisa_kuota' => 'integer',
        ];
    }

    public function pulau(): BelongsTo
    {
        return $this->belongsTo(Pulau::class, 'id_pulau', 'id_pulau');
    }

    public function kapal(): BelongsTo
    {
        return $this->belongsTo(Kapal::class, 'id_kapal', 'id_kapal');
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'id_jadwal', 'id_jadwal');
    }
}
