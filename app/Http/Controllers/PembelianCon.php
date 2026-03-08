<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembelianCon extends Controller
{
    public function storeinput(Request $request)
    {
        $request->validate([
            'kodeproduk' => 'required|exists:produks,id',
            'banyak' => 'required|integer|min:1',
            'harga' => 'required|numeric',
        ]);

        if (!Auth::check()) {
            return redirect('/admin/login');
        }

        $produk = Produk::findOrFail($request->kodeproduk);
        $totalBayar = $request->banyak * $request->harga;
        $user = Auth::user();

        // Check if user has sufficient balance
        if (!$user->hasSufficientBalance($totalBayar)) {
            return redirect()->back()->with('error', 
                'Saldo tidak cukup! Saldo Anda: Rp ' . number_format($user->saldo, 0, ',', '.') . 
                ', Dibutuhkan: Rp ' . number_format($totalBayar, 0, ',', '.')
            );
        }

        // Process purchase with balance deduction
        DB::transaction(function () use ($user, $produk, $request, $totalBayar) {
            // Deduct balance
            $user->saldo -= $totalBayar;
            $user->save();

            // Create purchase record
            Pembelian::create([
                'user_id' => $user->id,
                'produk_id' => $produk->id,
                'banyak' => $request->banyak,
                'bayar' => $totalBayar,
                'status' => 'Proses',
            ]);
        });

        return redirect('/')->with('success', 'Pembelian berhasil! Saldo Anda telah dikurangi.');
    }
}
