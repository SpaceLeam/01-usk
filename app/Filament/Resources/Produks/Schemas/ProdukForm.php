<?php

namespace App\Filament\Resources\Produks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode')
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                TextInput::make('tipe')
                    ->required(),
                TextInput::make('jenis')
                    ->required(),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
                TextInput::make('stok')
                    ->required()
                    ->numeric(),
                FileUpload::make('image')
                    ->label('Foto Produk')
                    ->disk('public')
                    ->directory('products')
                    ->image()
                    ->fetchFileInformation(false) // 🚀 FIX: Mengatasi hang "Waiting for size"
                    ->getUploadedFileNameForStorageUsing(function ($file) {
                        return bin2hex(random_bytes(20)) . '.' . $file->extension();
                    })
                    ->imagePreviewHeight('150')
                    ->columnSpanFull(),
            ]);
    }
}
