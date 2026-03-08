<?php

namespace App\Filament\Resources\Pembelians\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PembelianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_pembelian')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('user.name')
                    ->label('User')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('produk.nama')
                    ->label('Produk')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('banyak')
                    ->label('Jumlah')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('bayar')
                    ->label('Total Bayar')
                    ->numeric()
                    ->prefix('IDR')
                    ->disabled()
                    ->dehydrated(false),
                Select::make('status')
                    ->options([
                        'Proses' => 'Proses',
                        'Kirim' => 'Kirim',
                        'Selesai' => 'Selesai',
                        'Dibatalkan' => 'Dibatalkan',
                    ])
                    ->required()
                    ->helperText('Admin: Ubah status pembelian user'),
            ]);
    }
}
