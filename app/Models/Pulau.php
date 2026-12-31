<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_pulau', 'slug', 'dermaga_asal', 'deskripsi', 'gambar'])]
class Pulau extends Model
{
    use HasFactory;

    protected $table = 'pulau';

    protected $primaryKey = 'id_pulau';

    public function jadwalKeberangkatan(): HasMany
    {
        return $this->hasMany(JadwalKeberangkatan::class, 'id_pulau', 'id_pulau');
    }
}
