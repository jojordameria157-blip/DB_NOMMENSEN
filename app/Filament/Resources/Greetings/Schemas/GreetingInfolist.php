<?php

namespace App\Filament\Resources\Greetings\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class GreetingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('name')
                    ->label('Nama'),

                TextEntry::make('position')
                    ->label('Jabatan'),

                ImageEntry::make('photo')
                    ->label('Foto')
                    ->disk('public'),

                TextEntry::make('greeting_text')
                    ->label('Isi Sambutan')
                    ->html()
                    ->columnSpanFull(),

                TextEntry::make('created_at')
                    ->label('Dibuat')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->label('Diubah')
                    ->dateTime(),

            ]);
    }
}