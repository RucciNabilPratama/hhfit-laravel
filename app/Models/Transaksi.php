<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table      = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_member',
        'kode_transaksi',
        'total_harga',
        'metode_bayar',
        'bukti_bayar',
        'status',
        'alasan_tolak',
        'catatan',
        'verified_by',
        'verified_at',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi');
    }
}