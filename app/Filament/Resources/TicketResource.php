<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Models\Jadwal;
use App\Models\Ticket;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TicketResource extends Resource
{

    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {

        return $form
            ->schema([
                Forms\Components\TextInput::make('incoice_no')
                    ->disabled()
                    ->default(fn() => 'INV-' . now()->timestamp)
                    ->dehydrated(true),

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')->label('Customer')
                    ->required(),
                Forms\Components\Select::make('jadwal_id')
                    ->relationship('jadwal', 'id')
                    ->label('Jadwal')
                    ->live()
                    ->required()
                    ->afterStateUpdated(function (\Filament\Forms\Set $set, \Filament\Forms\Get $get) {
                        $jadwalId = $get('jadwal_id');
                        if ($jadwalId && $jadwal = Jadwal::find($jadwalId)) {
                            $set('total_harga', $jadwal->harga);
                        } else {
                            $set('total_harga', 0);
                        }
                    }),

                Forms\Components\TextInput::make('total_harga')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(true)
                    ->required()
                    ->afterStateHydrated(function (\Filament\Forms\Set $set, \Filament\Forms\Get $get) {
                        $jadwalId = $get('jadwal_id');
                        if ($jadwalId && $jadwal = Jadwal::find($jadwalId)) {
                            $set('total_harga', $jadwal->harga);
                        } else {
                            $set('total_harga', 0);
                        }
                    }),

                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'batal' => 'batal',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('incoice_no')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jadwal_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_harga')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
