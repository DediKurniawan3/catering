<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Paket;

class Pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'paket_id',
        'kode_pemesanan',
        'jenis_pemesanan',
        'jumlah_porsi',
        'total_harga',
        'tanggal_acara',
        'waktu_pengiriman',
        'alamat_pengiriman',
        'catatan',
        'status',
        'status_produksi',
    ];

    protected $casts = [
        'tanggal_acara' => 'date',
        'jumlah_porsi' => 'integer',
        'total_harga' => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailPemesanan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    // Relasi ke pembayaran
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'pemesanan_id');
    }
}
