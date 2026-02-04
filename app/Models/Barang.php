<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'merek',
        'stok',
        'kondisi',
        'tgl',
        'deskripsi',
        'foto',
    ];

    public function masuk()
    {
        return $this->hasMany(barang_masuk::class, 'barang_id');
    }

    public function keluar()
    {
        return $this->hasMany(barang_keluar::class, 'barang_id');
    }
}
