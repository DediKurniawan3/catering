<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $fillable = [
        'nama_bahan',
        'kategori',
        'stok',
        'satuan',
        'stok_minimum',
        'harga_satuan',
        'keterangan',
    ];

    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'bahan_baku_id');
    }

    public function menus()
    {
        return $this->belongsToMany(
            Menu::class,
            'menu_bahan_baku',
            'bahan_baku_id',
            'menu_id'
        )->withPivot('jumlah', 'satuan')
            ->withTimestamps();
    }
}
