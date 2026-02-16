<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StockCarburantResource\Pages;
use App\Enums\TypeCarburantEnum;
use App\Models\StockCarburant;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockCarburantResource extends Resource
{
    protected static ?string $model = StockCarburant::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-archive-box'; }
    public static function getNavigationGroup(): ?string { return 'Carburant'; }
    public static function getNavigationLabel(): string { return 'Stock Carburant'; }
    public static function getModelLabel(): string { return 'Approvisionnement'; }
    public static function getPluralModelLabel(): string { return 'Stock Carburant'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('RÃ©ception de carburant')
                ->schema([
                    Forms\Components\Select::make('type_carburant')
                        ->options(TypeCarburantEnum::class)
                        ->required(),
                    Forms\Components\TextInput::make('quantite_recue')
                        ->label('QuantitÃ© reÃ§ue (litres/tickets)')
                        ->required()
                        ->numeric()
                        ->minValue(1),
                    Forms\Components\DatePicker::make('date_reception')
                        ->label('Date de rÃ©ception')
                        ->required()
                        ->default(now()),
                    Forms\Components\Select::make('fournisseur_id')
                        ->label('Fournisseur')
                        ->relationship('fournisseur', 'raison_sociale', fn (Builder $query) => $query->actif()->carburant())
                        ->preload()
                        ->searchable()
                        ->required(),
                    Forms\Components\TextInput::make('reference_bon')
                        ->label('RÃ©fÃ©rence bon de commande')
                        ->maxLength(100),
                    Forms\Components\Select::make('exercice_id')
                        ->label('Exercice')
                        ->relationship('exercice', 'annee')
                        ->default(fn () => \App\Models\Exercice::where('statut', 'ouvert')->latest('annee')->value('id'))
                        ->required(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date_reception')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type_carburant')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (TypeCarburantEnum $state) => $state->label())
                    ->color(fn (TypeCarburantEnum $state) => $state->color()),
                Tables\Columns\TextColumn::make('quantite_recue')
                    ->label('QuantitÃ©')
                    ->numeric(0)
                    ->sortable(),
                Tables\Columns\TextColumn::make('fournisseur.raison_sociale')
                    ->label('Fournisseur')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reference_bon')
                    ->label('RÃ©f. bon'),
                Tables\Columns\TextColumn::make('user.nom')
                    ->label('Saisi par'),
                Tables\Columns\TextColumn::make('exercice.annee')
                    ->label('Exercice'),
            ])
            ->defaultSort('date_reception', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type_carburant')
                    ->options(TypeCarburantEnum::class),
                Tables\Filters\SelectFilter::make('fournisseur_id')
                    ->label('Fournisseur')
                    ->relationship('fournisseur', 'raison_sociale'),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStockCarburants::route('/'),
            'create' => Pages\CreateStockCarburant::route('/create'),
            'edit' => Pages\EditStockCarburant::route('/{record}/edit'),
        ];
    }
}

