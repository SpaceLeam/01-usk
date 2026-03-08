<?php

namespace App\Filament\Resources\Pembelians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\Summarizers\Count;
use Filament\Tables\Table;

class PembeliansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('user.avatar_url')
                    ->label('Avatar')
                    ->circular()
                    ->defaultImageUrl('https://ui-avatars.com/api/?name=' . urlencode('User')),
                TextColumn::make('user.name')
                    ->label('Pembeli')
                    ->sortable(),
                TextColumn::make('produk.nama')
                    ->label('Produk')
                    ->sortable(),
                TextColumn::make('kode_pembelian')
                    ->searchable(),
                TextColumn::make('banyak')
                    ->numeric()
                    ->sortable()
                    ->summarize([
                        Sum::make()->label('Total Produk Dibeli'),
                    ]),
                TextColumn::make('bayar')
                    ->money('IDR')
                    ->sortable()
                    ->summarize([
                        Sum::make()->label('Total Uang Keluar')->money('IDR'),
                    ]),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Selesai' => 'success',      // Green
                        'Proses' => 'warning',       // Orange
                        'Dibatalkan' => 'danger',    // Red
                        'Pending' => 'gray',         // Gray
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
