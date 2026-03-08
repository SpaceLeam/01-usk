<?php

namespace App\Filament\Widgets;

use App\Models\Pembelian;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class RecentPurchasesWidget extends BaseWidget
{
    protected static ?string $heading = 'Pembelian Terakhir';
    
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Pembelian::query()
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('produk.nama')
                    ->label('Produk'),
                Tables\Columns\TextColumn::make('banyak')
                    ->label('Qty')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('bayar')
                    ->label('Total')
                    ->money('IDR'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Selesai' => 'success',
                        'Proses' => 'warning',
                        'Dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ]);
    }

    public static function canView(): bool
    {
        return Auth::user()?->role === 'Guest';
    }
}
