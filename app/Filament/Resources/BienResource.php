<?php

namespace App\Filament\Resources;

use App\Models\Bien;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BienResource extends Resource
{
    protected static ?string $model = Bien::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-archive-box';
    }

    public static function getNavigationLabel(): string
    {
        return 'Inventaire';
    }

    public static function getModelLabel(): string
    {
        return 'bien';
    }

    public static function getPluralModelLabel(): string
    {
        return 'biens';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Patrimoine';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\BienResource\Pages\ListBiens::route('/'),
            'create' => \App\Filament\Resources\BienResource\Pages\CreateBien::route('/create'),
            'edit' => \App\Filament\Resources\BienResource\Pages\EditBien::route('/{record}/edit'),
        ];
    }
}
