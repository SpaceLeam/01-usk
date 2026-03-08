<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Produk;
use App\Models\User;

// Fix product image
$p = Produk::where('nama', 'like', '%yusuf%')->first();
if ($p) {
    $p->image = '2c869867d8e02bfb1be9a90530f4bb63e9b6ba02.jpg';
    $p->save();
    echo "Image updated for: " . $p->nama . "\n";
}

// Update user balance
$u = User::first();
if ($u) {
    $u->saldo = 10000000;
    $u->save();
    echo "User " . $u->name . " saldo updated to: " . $u->saldo . "\n";
}
