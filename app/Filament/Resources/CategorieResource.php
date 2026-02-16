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
    public static function getNavigationLabel(): string { return 'CatÃ©gories de biens'; }
    public static function getModelLabel(): string { return 'CatÃ©gorie'; }
    public static function getPluralModelLabel(): string { return 'CatÃ©gories'; }
    public static function getNavigationSort(): ?int { return 2; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('DÃ©finition de la catÃ©gorie')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(10)
                        ->placeholder('Ex: VEH, MOTO, IT, LOG')
                        ->helperText('Code court utilisÃ© dans le code inventaire'),
                    Forms\Components\TextInput::make('libelle')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Ex: VÃ©hicules automobiles'),
                    Forms\Components\Select::make('nature')
                        ->options(NatureEnum::class)
                        ->required()
                        ->live()
                        ->helperText('DÃ©termine le comportement: carburant, expiration, Ã©tats...'),
                    Forms\Components\Select::make('type_compteur')
                        ->options(TypeCompteurEnum::class)
                        ->default('aucun')
                        ->visible(fn (Forms\Get $get) => $get('nature') === 'motorise')
                        ->required(fn (Forms\Get $get) => $get('nature') === 'motorise')
                        ->helperText('Km pour vÃ©hicules/motos, Heures pour groupes/engins'),
                    Forms\Components\TextInput::make('duree_amortissement')
                        ->label('DurÃ©e d\'amortissement (annÃ©es)')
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
                        ->helperText('Inactif = masquÃ© dans les formulaires'),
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
                    ->formatStateUsing(fn (?TypeCompteurEnum $state) => $state?->label() ?? 'â€”')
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
            ->recordActions([
                \Filament\Actions\EditAction::make(),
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

