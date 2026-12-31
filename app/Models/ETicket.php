<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_pemesanan',
    'kode_qr',
    'status_checkin',
    'waktu_checkin',
])]
class ETicket extends Model
{
    use HasFactory;

    protected $table = 'e_ticket';

    protected $primaryKey = 'id_ticket';

    protected function casts(): array
    {
        return [
            'waktu_checkin' => 'datetime',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }
}
