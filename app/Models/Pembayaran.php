<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
    'spk_id', 'order_id', 'jumlah', 'tipe', 'sumber', 'status',
    'snap_token', 'metode', 'catatan', 'dibayar_pada',
];

    protected $casts = ['dibayar_pada' => 'datetime'];

    public function spk() { return $this->belongsTo(Spk::class); }
}