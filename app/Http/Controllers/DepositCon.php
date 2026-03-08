<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DepositCon extends Controller
{
    public function showDepositPage()
    {
        return view('deposit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:10000|max:10000000', // Min 10k, Max 10jt
        ]);

        // Create deposit record with Proses status (waiting admin approval)
        Deposit::create([
            'user_id' => Auth::id(),
            'jumlah' => $request->jumlah,
            'status' => 'Proses', // Admin will approve
        ]);

        return redirect()->route('home')->with('success', 'Permintaan deposit berhasil! Menunggu persetujuan admin.');
    }
}
