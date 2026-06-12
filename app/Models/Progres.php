<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Progres extends Model
{
    protected $table      = 'progres';
    protected $primaryKey = 'id_progres';
    public    $timestamps = false;

    protected $fillable = [
        'id_member',
        'tanggal',
        'berat_badan',
        'tinggi_badan',
        'catatan',
        'created_at',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }
}