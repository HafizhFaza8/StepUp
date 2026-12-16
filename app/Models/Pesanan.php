<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_user',
        'alamat_pengiriman',
        'tgl_pesanan',
        'total_harga',
        'status_pengiriman',
        'resi',
        'metode_bayar',
        'status_bayar',
    ];

    protected $casts = [
        'tgl_pesanan' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function detailPesanan()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }
}
