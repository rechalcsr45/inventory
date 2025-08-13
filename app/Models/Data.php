<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Data extends Model
{
    protected $table = 'barang';
    protected $fillable = [
        'id_brg',
        'name',
        'name_sup',
        'stok',
        'stok_min',
        'satuan',
        'jenis',
    ];
    public function satuans()
    {
        return $this->belongsTo(Satuan::class, 'satuan');
    }
    
    public function suplier()
    {
        return $this->belongsTo(Suplier::class, 'name_sup');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'jenis');
    }

    public function barmas()
    {
        return $this->hasMany(Barmas::class, 'id_brg');
    }

    use HasFactory; 
}
