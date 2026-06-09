<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table      = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $timestamps    = false;

    protected $fillable = [
        'nama_kelas',
        'deskripsi',
        'jadwal',
        'kuota',
        'harga',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_kelas');
    }
}