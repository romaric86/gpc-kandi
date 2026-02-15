<?php

namespace App\Filament\Resources;

use App\Models\Service;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-building-office';
    }

    public static function getNavigationLabel(): string
    {
        return 'Services';
    }

    public static function getModelLabel(): string
    {
        return 'service';
    }

    public static function getPluralModelLabel(): string
    {
        return 'services';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Parametres';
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
            'index' => \App\Filament\Resources\ServiceResource\Pages\ListServices::route('/'),
            'create' => \App\Filament\Resources\ServiceResource\Pages\CreateService::route('/create'),
            'edit' => \App\Filament\Resources\ServiceResource\Pages\EditService::route('/{record}/edit'),
        ];
    }
}
