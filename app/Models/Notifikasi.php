<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    public $timestamps = false;

    protected $fillable = [
        'id_user', 'id_admin', 'judul', 'pesan', 'tipe', 'is_read'
    ];

    // Helper: buat notifikasi untuk user
    public static function buatUntukUser($id_user, $judul, $pesan, $tipe = 'info')
    {
        return self::create([
            'id_user'    => $id_user,
            'id_admin'   => null,
            'judul'      => $judul,
            'pesan'      => $pesan,
            'tipe'       => $tipe,
            'is_read'    => 0,
            'created_at' => now(),
        ]);
    }

    // Helper: buat notifikasi untuk admin
    public static function buatUntukAdmin($judul, $pesan, $tipe = 'info')
    {
        return self::create([
            'id_user'    => null,
            'id_admin'   => 1,
            'judul'      => $judul,
            'pesan'      => $pesan,
            'tipe'       => $tipe,
            'is_read'    => 0,
            'created_at' => now(),
        ]);
    }
}