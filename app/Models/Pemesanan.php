<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'kode_booking',
    'id_user',
    'id_jadwal',
    'jumlah_penumpang',
    'total_bayar',
    'status_pesanan',
    'batas_bayar',
])]
class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';

    protected $primaryKey = 'id_pemesanan';

    protected function casts(): array
    {
        return [
            'jumlah_penumpang' => 'integer',
            'total_bayar' => 'decimal:2',
            'batas_bayar' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function jadwalKeberangkatan(): BelongsTo
    {
        return $this->belongsTo(JadwalKeberangkatan::class, 'id_jadwal', 'id_jadwal');
    }

    public function detailPenumpang(): HasMany
    {
        return $this->hasMany(DetailPenumpang::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function eTicket(): HasOne
    {
        return $this->hasOne(ETicket::class, 'id_pemesanan', 'id_pemesanan');
    }
}
