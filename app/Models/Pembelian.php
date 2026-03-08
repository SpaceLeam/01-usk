<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'produk_id',
        'kode_pembelian',
        'banyak',
        'bayar',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    protected static function booted()
    {
        static::creating(function ($pembelian) {
            if (!$pembelian->kode_pembelian) {
                // Use higher precision and random bytes to prevent test collisions
                $pembelian->kode_pembelian = 'P-' . $pembelian->produk_id . '-' . $pembelian->user_id . '-' . bin2hex(random_bytes(4));
            }
        });

        static::updated(function ($pembelian) {
            // Check if status changed to 'Dibatalkan'
            if ($pembelian->isDirty('status') && $pembelian->status === 'Dibatalkan') {
                $user = $pembelian->user;
                if ($user) {
                    $user->saldo += $pembelian->bayar;
                    $user->save();
                }
            }
        });
    }
}
