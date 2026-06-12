<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table      = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';
    public    $timestamps = false;

    protected $fillable = [
        'id_member',
        'subjek',
        'pesan',
        'balasan',
        'status',
        'created_at',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }
}