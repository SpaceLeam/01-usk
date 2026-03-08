<?php

namespace App\Observers;

use App\Models\Deposit;

class DepositObserver
{
    /**
     * Handle the Deposit "updated" event.
     */
    public function updated(Deposit $deposit): void
    {
        // If admin changes status from Proses to Berhasil, add balance to user
        if ($deposit->isDirty('status') && $deposit->status === 'Berhasil') {
            $previousStatus = $deposit->getOriginal('status');
            
            // Only add balance if previous status was Proses (prevent duplicate additions)
            if ($previousStatus === 'Proses') {
                $user = $deposit->user;
                $user->saldo += $deposit->jumlah;
                $user->save();
            }
        }
        
        // If admin changes status from Berhasil back to Proses or Gagal, deduct balance
        if ($deposit->isDirty('status') && $deposit->status !== 'Berhasil') {
            $previousStatus = $deposit->getOriginal('status');
            
            // Only deduct if previous status was Berhasil
            if ($previousStatus === 'Berhasil') {
                $user = $deposit->user;
                $user->saldo -= $deposit->jumlah;
                
                // Prevent negative balance
                if ($user->saldo < 0) {
                    $user->saldo = 0;
                }
                
                $user->save();
            }
        }
    }
}
