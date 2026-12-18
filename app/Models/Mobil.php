<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $fillable = [
        'merk_tipe', 
        'plat_nomor', 
        'stnk_atas_nama', 
        'no_rangka', 
        'harga_jabodetabek',
        'harga_luar_jabodetabek',
        'status', 
        'foto_mobil'
    ];

    public function spks()
    {
        return $this->hasMany(Spk::class);
    }
}