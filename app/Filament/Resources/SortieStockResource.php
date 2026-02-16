<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SortieStockResource\Pages;
use App\Models\SortieStock;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SortieStockResource extends Resource
{
    protected static ?string $model = SortieStock::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-arrow-up-tray'; }
    public static function getNavigationGroup(): ?string { return 'Magasin'; }
    public static function getNavigationLabel(): string { return 'Sorties de stock'; }
    public static function getModelLabel(): string { return 'Sortie de stock'; }
    public static function getPluralModelLabel(): string { return 'Sorties de stock'; }
    public static function getNavigationSort(): ?int { return 4; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Bon de sortie')
                ->schema([
                    Forms\Components\TextInput::make('reference_bon')
                        ->label('RÃ©fÃ©rence bon')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->default(fn () => SortieStock::genererReference()),
                    Forms\Components\DatePicker::make('date_sortie')
                        ->required()->default(now()),
                    Forms\Components\Select::make('service_id')
                        ->label('Service demandeur')
                        ->relationship('service', 'nom', fn (Builder $query) => $query->actif())
                        ->preload()->searchable()->required(),
                    Forms\Components\Select::make('beneficiaire_id')
                        ->label('BÃ©nÃ©ficiaire')
                        ->relationship('beneficiaire', 'nom', fn (Builder $query) => $query->actif())
                        ->preload()->searchable()->required(),
                    Forms\Components\TextInput::make('motif')
                        ->label('Motif / Objet')
                        ->maxLength(255),
                    Forms\Components\Select::make('exercice_id')
                        ->label('Exercice')
                        ->relationship('exercice', 'annee')
                        ->default(fn () => \App\Models\Exercice::where('statut', 'ouvert')->latest('annee')->value('id'))
                        ->required(),
                    Forms\Components\Textarea::make('observation')->rows(2),
                ])->columns(2),

            Forms\Components\Section::make('Articles distribuÃ©s')
                ->schema([
                    Forms\Components\Repeater::make('lignes')
                        ->relationship()
                        ->schema([
                            Forms\Components\Select::make('article_id')
                                ->label('Article')
                                ->relationship('article', 'designation', fn (Builder $query) => $query->actif())
                                ->preload()->searchable()->required()
                                ->columnSpan(3),
                            Forms\Components\TextInput::make('quantite_demandee')
                                ->label('QtÃ© demandÃ©e')
                                ->numeric()->required()->minValue(1)
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('quantite_accordee')
                                ->label('QtÃ© accordÃ©e')
                                ->numeric()->required()->minValue(0)
                                ->columnSpan(1),
                        ])
                        ->columns(5)
                        ->minItems(1)
                        ->addActionLabel('Ajouter un article')
                        ->defaultItems(1),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_bon')
                    ->label('RÃ©fÃ©rence')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('date_sortie')
                    ->label('Date')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('service.nom')
                    ->label('Service')->sortable(),
                Tables\Columns\TextColumn::make('beneficiaire.nom')
                    ->label('BÃ©nÃ©ficiaire'),
                Tables\Columns\TextColumn::make('lignes_count')
                    ->label('Nb articles')->counts('lignes'),
                Tables\Columns\TextColumn::make('user.nom')
                    ->label('Saisi par'),
            ])
            ->defaultSort('date_sortie', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('service_id')
                    ->label('Service')
                    ->relationship('service', 'nom'),
            ])
            ->recordActions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSortieStocks::route('/'),
            'create' => Pages\CreateSortieStock::route('/create'),
            'edit' => Pages\EditSortieStock::route('/{record}/edit'),
        ];
    }
}

