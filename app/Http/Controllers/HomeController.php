<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::all();

        // Top 5 most purchased products
        $topProducts = Pembelian::select('produk_id', DB::raw('SUM(banyak) as total_sold'))
            ->groupBy('produk_id')
            ->orderBy('total_sold', 'DESC')
            ->limit(5)
            ->with('produk')
            ->get();

        // Product type statistics
        $typeStats = Pembelian::join('produks', 'pembelians.produk_id', '=', 'produks.id')
            ->select('produks.tipe', DB::raw('SUM(pembelians.banyak) as total'))
            ->groupBy('produks.tipe')
            ->orderBy('total', 'DESC')
            ->get();

        return view('utama', compact('produk', 'topProducts', 'typeStats'));
    }

    public function catalog()
    {
        return view('katalog');
    }
}
