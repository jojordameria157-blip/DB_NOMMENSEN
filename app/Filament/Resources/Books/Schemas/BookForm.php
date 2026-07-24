<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->required(),

            TextInput::make('author')
                ->label('Penulis')
                ->required(),

            TextInput::make('category')
                ->label('Kategori')
                ->required(),

            TextInput::make('publication_year')
                ->label('Tahun Terbit')
                ->numeric()
                ->required(),

            TextInput::make('stock')
                ->label('Stok')
                ->numeric()
                ->minValue(0)
                ->required(),

            FileUpload::make('cover')
                ->label('Sampul')
                ->image()
                ->directory('covers'),
        ]);
    }
}