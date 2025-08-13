<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barkel extends Model
{
    use HasFactory;
    protected $table = 'barkel';

    protected $fillable = [
        'id_transaksi',
        'id_brg',
        'tanggal',
        'jumlah_keluar',
        'sisa_stok',
    ];

    public function barang()
    {
        return $this->belongsTo(Data::class, 'id_brg', 'id_brg');
    }
}
