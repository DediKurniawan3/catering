<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'foto',
        'tersedia',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'tersedia' => 'boolean',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function pakets()
    {
        return $this->belongsToMany(Paket::class, 'paket_menu')
            ->withTimestamps();
    }

    public function bahanBaku()
    {
        return $this->belongsToMany(
            BahanBaku::class,
            'menu_bahan_baku',
            'menu_id',
            'bahan_baku_id'
        )->withPivot('jumlah', 'satuan')
            ->withTimestamps();
    }
}
