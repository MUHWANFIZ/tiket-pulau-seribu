<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_kapal', 'jenis_kapal', 'kapasitas_maks'])]
class Kapal extends Model
{
    use HasFactory;

    protected $table = 'kapal';

    protected $primaryKey = 'id_kapal';

    protected function casts(): array
    {
        return [
            'kapasitas_maks' => 'integer',
        ];
    }

    public function jadwalKeberangkatan(): HasMany
    {
        return $this->hasMany(JadwalKeberangkatan::class, 'id_kapal', 'id_kapal');
    }
}
