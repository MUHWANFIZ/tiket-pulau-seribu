<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_pemesanan',
    'nik',
    'nama_penumpang',
    'jenis_kelamin',
    'nomor_kursi',
])]
class DetailPenumpang extends Model
{
    use HasFactory;

    protected $table = 'detail_penumpang';

    protected $primaryKey = 'id_detail';

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }
}
