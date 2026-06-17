<?php

namespace App\Filament\Resources\Admins\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class AdminsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->visibility('public')
                    ->getStateUsing(fn ($record) => $record->image)
                    ->defaultImageUrl(asset('images/no-image.png'))
                    ->size(80),

                TextColumn::make('nama')
                    ->searchable(),

                TextColumn::make('nip')
                    ->searchable(),

                TextColumn::make('jabatan')
                    ->searchable(),

            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}