<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'member';
    protected $primaryKey = 'id_member';
    public $timestamps = false;

    protected $fillable = [
        'id_user', 'no_hp', 'alamat', 'tanggal_daftar', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_member');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_member');
    }

    public function konsultasi()
    {
        return $this->hasMany(Konsultasi::class, 'id_member');
    }

    public function progres()
    {
        return $this->hasMany(Progres::class, 'id_member');
    }
}