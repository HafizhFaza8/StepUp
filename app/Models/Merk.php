<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merk extends Model
{
    protected $table = 'merk';

    protected $primaryKey = 'id_merk';

    protected $fillable = [
        'nama_merk',
    ];

    public function produk()
    {
        return $this->hasMany(
            ProdukSepatu::class,
            'id_merk',
            'id_merk'
        );
    }
}
