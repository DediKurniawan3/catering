<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_paket',
        'jenis_acara',
        'deskripsi',
        'harga_per_porsi',
        'minimal_porsi',
        'foto',
        'tersedia',
    ];

    protected $casts = [
        'harga_per_porsi' => 'decimal:2',
        'minimal_porsi' => 'integer',
        'tersedia' => 'boolean',
    ];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'paket_menu')
            ->withTimestamps();
    }
}
