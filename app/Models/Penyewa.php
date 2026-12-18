<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'nik', 'no_hp', 'pekerjaan', 'alamat', 
        'status', 'catatan', 'foto_ktp', 'foto_sim'
    ];

    public function spks()
    {
        return $this->hasMany(Spk::class);
    }
}