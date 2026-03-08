<?php

namespace App\Filament\Resources\Deposits;

use App\Filament\Resources\Deposits\Pages\ManageDeposits;
use App\Models\Deposit;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Hidden;

class DepositResource extends Resource
{
    protected static ?string $model = Deposit::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Deposit Keuangan';

    protected static ?string $pluralModelLabel = 'Deposit Keuangan';

    protected static ?string $modelLabel = 'Deposit';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()?->role === 'Guest') {
            return $query->where('user_id', auth()->id());
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        // Allow all users to create (request) a deposit, but we'll restrict fields in form()
        return true;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_deposit')
                    ->placeholder('Otomatis')
                    ->disabled()
                    ->dehydrated(false)
                    ->hidden(fn (?Deposit $record) => $record === null),
                
                // If creating, hide user_id and set to current user, if editing show as disabled text
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->default(auth()->id())
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->label('User'),

                TextInput::make('jumlah')
                    ->numeric()
                    ->required()
                    ->prefix('Rp')
                    ->disabled(fn (?Deposit $record) => $record !== null && auth()->user()?->role !== 'Admin') // Admin can edit if needed, but usually disabled
                    ->placeholder('Masukkan jumlah deposit (min 10.000)'),

                Select::make('status')
                    ->options([
                        'Proses' => 'Proses',
                        'Berhasil' => 'Berhasil',
                        'Gagal' => 'Gagal',
                    ])
                    ->default('Proses')
                    ->required()
                    ->disabled(fn () => auth()->user()?->role !== 'Admin') // Only admin can change status
                    ->helperText(fn () => auth()->user()?->role === 'Admin' ? 'Admin: Ubah status untuk approve/reject deposit' : 'Status akan diperbarui oleh admin'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kode_deposit')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jumlah')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Berhasil' => 'success',
                        'Proses' => 'warning',
                        'Gagal' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDeposits::route('/'),
        ];
    }
}
