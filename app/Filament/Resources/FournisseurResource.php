<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FournisseurResource\Pages;
use App\Enums\TypeFournisseurEnum;
use App\Models\Fournisseur;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FournisseurResource extends Resource
{
    protected static ?string $model = Fournisseur::class;
    public static function getNavigationIcon(): ?string { return 'heroicon-o-truck'; }

    public static function getNavigationGroup(): ?string { return 'Administration'; }
    public static function getNavigationLabel(): string { return 'Fournisseurs'; }
    public static function getModelLabel(): string { return 'Fournisseur'; }
    public static function getNavigationSort(): ?int { return 4; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Informations du fournisseur')
                ->schema([
                    Forms\Components\TextInput::make('raison_sociale')
                        ->required()->maxLength(255),
                    Forms\Components\Select::make('type')
                        ->options(TypeFournisseurEnum::class)
                        ->required(),
                    Forms\Components\TextInput::make('telephone')
                        ->tel()->maxLength(20),
                    Forms\Components\TextInput::make('email')
                        ->email()->maxLength(255),
                    Forms\Components\TextInput::make('adresse')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('ville')
                        ->maxLength(100),
                    Forms\Components\Textarea::make('observation')->rows(2),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('raison_sociale')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn (TypeFournisseurEnum $state) => $state->label()),
                Tables\Columns\TextColumn::make('telephone'),
                Tables\Columns\TextColumn::make('ville'),
                Tables\Columns\IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(TypeFournisseurEnum::class),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFournisseurs::route('/'),
            'create' => Pages\CreateFournisseur::route('/create'),
            'edit' => Pages\EditFournisseur::route('/{record}/edit'),
        ];
    }
}

