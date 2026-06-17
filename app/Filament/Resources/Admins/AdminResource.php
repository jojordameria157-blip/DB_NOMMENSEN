<?php

namespace App\Filament\Resources\Admins;

use App\Models\Admin;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;

use App\Filament\Resources\Admins\AdminResource\Pages;
use App\Filament\Resources\Admins\Tables\AdminsTable;

use Filament\Tables\Table;

class AdminResource extends Resource
{
    protected static ?string $model = Admin::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-m-user';

    protected static ?string $navigationLabel = 'Admin / Staf';

    protected static ?string $modelLabel = 'Admin';

    protected static ?string $pluralModelLabel = 'Admin / Staf';

    protected static ?int $navigationSort = 2;

    protected static string | \UnitEnum | null $navigationGroup = 'Manajemen SDM';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                Forms\Components\TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('nip')
                    ->label('NIP')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('jabatan')
                    ->label('Jabatan')
                    ->required()
                    ->maxLength(255),

                Forms\Components\FileUpload::make('image')
                    ->label('Foto')
                    ->image()
                    ->disk('public')
                    ->directory('admins')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->maxSize(2048)
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return AdminsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdmins::route('/'),
            'create' => Pages\CreateAdmin::route('/create'),
            'edit' => Pages\EditAdmin::route('/{record}/edit'),
        ];
    }
}