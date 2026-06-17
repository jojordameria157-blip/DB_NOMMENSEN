<?php

namespace App\Filament\Resources\Cooperations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class CooperationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Nama Kerjasama'),

                FileUpload::make('logo')
                    ->image()
                    ->directory('cooperations')
                    ->label('logo'),
            ]);
    }
}