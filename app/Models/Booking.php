<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table      = 'booking';
    protected $primaryKey = 'id_booking';
    public    $timestamps = false;

    protected $fillable = [
        'id_member',
        'id_kelas',
        'tanggal_booking',
        'batas_bayar',
        'status',
        'absensi',
        'waktu_absensi',
        'verified_by',
        'metode_bayar',
        'nominal_bayar',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}