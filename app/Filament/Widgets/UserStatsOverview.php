<?php

namespace App\Filament\Widgets;

use App\Models\Pembelian;
use App\Models\Deposit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class UserStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        // Total Spending (Selesai status)
        $totalSpending = Pembelian::where('user_id', $user->id)
            ->where('status', 'Selesai')
            ->sum('bayar');

        // Total Successful Deposits
        $totalDeposits = Deposit::where('user_id', $user->id)
            ->where('status', 'Berhasil')
            ->sum('jumlah');

        return [
            Stat::make('Saldo Saat Ini', 'Rp ' . number_format($user->saldo, 0, ',', '.'))
                ->description('Total saldo yang tersedia')
                ->descriptionIcon('heroicon-m-wallet')
                ->color('success'),

            Stat::make('Total Pengeluaran', 'Rp ' . number_format($totalSpending, 0, ',', '.'))
                ->description('Total pembelian selesai')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('danger'),

            Stat::make('Total Deposit Berhasil', 'Rp ' . number_format($totalDeposits, 0, ',', '.'))
                ->description('Total uang masuk')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),
        ];
    }

    public static function canView(): bool
    {
        return Auth::user()?->role === 'Guest';
    }
}
