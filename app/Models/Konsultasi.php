<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table      = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';

    protected $fillable = [
        'id_member',
        'judul',
        'pesan',
        'balasan',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }
}