<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBahanBaku extends Model
{
    protected $table = 'stok_bahan_baku';
    protected $primaryKey = 'id_stok';
    protected $fillable = [
        'nama_bahan',
        'jumlah_stok',
        'satuan',
        'batas_minimum',
        'tanggal_update'
    ];

    protected $casts = [
        'tanggal_update' => 'datetime',
    ];
    protected $guarded = [];

}
