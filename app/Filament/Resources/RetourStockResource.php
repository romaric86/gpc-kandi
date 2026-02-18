<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RetourStockResource\Pages;
use App\Models\RetourStock;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;

class RetourStockResource extends Resource
{
    protected static ?string $model = RetourStock::class;

    public static function getNavigationIcon(): ?string { 
        return "heroicon-o-arrow-uturn-left"; 
    }
    
    public static function getNavigationGroup(): ?string { 
        return "Magasin"; 
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Section::make("Informations de base")
                ->schema([
                    Forms\Components\TextInput::make("reference_bon")
                        ->label("Référence")
                        ->required(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make("reference_bon")
                ->label("Référence"),
        ])
        ->recordActions([
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            "index" => Pages\ListRetourStocks::route("/"),
        ];
    }
}
