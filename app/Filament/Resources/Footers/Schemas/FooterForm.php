<?php

namespace App\Filament\Resources\Footers\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class FooterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\FileUpload::make('image')
                    ->label('Logo Universitas')
                    ->image()
                    ->directory('footers')
                    ->visibility('public')
                    ->required(),

                Forms\Components\TextInput::make('alamat')
                    ->label('Alamat Lengkap')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('link_gmaps')
                    ->label('Link Google Maps')
                    ->url()
                    ->required(),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),

                Forms\Components\TextInput::make('wa')
                    ->label('WhatsApp')
                    ->required(),

                Forms\Components\TextInput::make('link_instagram')
                    ->label('Instagram')
                    ->url(),

                Forms\Components\TextInput::make('link_youtube')
                    ->label('YouTube')
                    ->url(),

                Forms\Components\TextInput::make('link_linkedin')
                    ->label('LinkedIn')
                    ->url(),

                Forms\Components\TextInput::make('link_facebook')
                    ->label('Facebook')
                    ->url(),
            ])
            ->columns(2);
    }
}