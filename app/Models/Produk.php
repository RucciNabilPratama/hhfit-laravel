<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table      = 'produk';
    protected $primaryKey = 'id';
    public    $timestamps = false;

    protected $fillable = [
        'nama_produk',
        'kategori_produk',
        'deskripsi',
        'harga',
        'stok',
        'status_produk',
        'foto_produk',
    ];

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_produk', 'id');
    }
}