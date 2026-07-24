<?php

namespace App\Filament\Resources\Greetings\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;

class GreetingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->label('Nama')
                    ->required(),

                TextInput::make('position')
                    ->label('Jabatan')
                    ->required(),

                FileUpload::make('photo')
                    ->label('Foto Pimpinan')
                    ->image()
                    ->directory('greetings')
                    ->disk('public')
                    ->required(),

                RichEditor::make('greeting_text')
                    ->label('Isi Sambutan')
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'bulletList',
                        'orderedList',
                        'link',
                        'h2',
                        'h3',
                        'blockquote',
                        'redo',
                        'undo',
                    ])
                    ->required()
                    ->helperText('Tulis isi sambutan pimpinan universitas.')
                    ->columnSpanFull(),
            ]);
    }
}