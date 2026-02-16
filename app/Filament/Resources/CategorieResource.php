<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategorieResource\Pages;
use App\Enums\NatureEnum;
use App\Enums\TypeCompteurEnum;
use App\Models\Categorie;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategorieResource extends Resource
{
    protected static ?string $model = Categorie::class;
    public static function getNavigationIcon(): ?string { return 'heroicon-o-tag'; }

    public static function getNavigationGroup(): ?string { return 'Administration'; }
    public static function getNavigationLabel(): string { return 'Catégories de biens'; }
    public static function getModelLabel(): string { return 'Catégorie'; }
    public static function getPluralModelLabel(): string { return 'Catégories'; }
    public static function getNavigationSort(): ?int { return 2; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Définition de la catégorie')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(10)
                        ->placeholder('Ex: VEH, MOTO, IT, LOG')
                        ->helperText('Code court utilisé dans le code inventaire'),
                    Forms\Components\TextInput::make('libelle')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Ex: Véhicules automobiles'),
                    Forms\Components\Select::make('nature')
                        ->options(NatureEnum::class)
                        ->required()
                        ->live()
                        ->helperText('Détermine le comportement: carburant, expiration, états...'),
                    Forms\Components\Select::make('type_compteur')
                        ->options(TypeCompteurEnum::class)
                        ->default('aucun')
                        ->visible(fn (Forms\Get $get) => $get('nature') === 'motorise')
                        ->required(fn (Forms\Get $get) => $get('nature') === 'motorise')
                        ->helperText('Km pour véhicules/motos, Heures pour groupes/engins'),
                    Forms\Components\TextInput::make('duree_amortissement')
                        ->label('Durée d\'amortissement (années)')
                        ->required()
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(50)
                        ->default(5),
                    Forms\Components\Textarea::make('description')
                        ->rows(2)
                        ->maxLength(500),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')
                        ->default(true)
                        ->helperText('Inactif = masqué dans les formulaires'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('libelle')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nature')
                    ->badge()
                    ->formatStateUsing(fn (NatureEnum $state) => $state->label())
                    ->color(fn (NatureEnum $state) => $state->color())
                    ->sortable(),
                Tables\Columns\TextColumn::make('type_compteur')
                    ->formatStateUsing(fn (?TypeCompteurEnum $state) => $state?->label() ?? '—')
                    ->sortable(),
                Tables\Columns\TextColumn::make('duree_amortissement')
                    ->label('Amort.')
                    ->suffix(' ans')
                    ->sortable(),
                Tables\Columns\TextColumn::make('biens_count')
                    ->label('Nb biens')
                    ->counts('biens')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('nature')
                    ->options(NatureEnum::class),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Statut'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategorie::route('/create'),
            'edit' => Pages\EditCategorie::route('/{record}/edit'),
        ];
    }
}
