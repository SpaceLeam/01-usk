<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Deposit extends Model
{
    protected $fillable = [
        'user_id',
        'kode_deposit',
        'jumlah',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($deposit) {
            if (empty($deposit->kode_deposit)) {
                $deposit->kode_deposit = 'DEP-' . strtoupper(Str::random(10));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
