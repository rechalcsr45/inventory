<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barmas extends Model
{
    use HasFactory;

    protected $table = 'barmas';

    protected $fillable = [
        'id_transaksi',
        'id_brg',
        'tanggal',
        'jumlah_masuk',
        'total_stok',
    ];

    public function barang()
    {
        return $this->belongsTo(Data::class, 'id_brg','id_brg');
    }
    
}
