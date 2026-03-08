<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produk extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'tipe',
        'jenis',
        'harga',
        'stok',
        'image',
    ];

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class);
    }
}
