<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EntreeStockResource\Pages;
use App\Models\EntreeStock;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EntreeStockResource extends Resource
{
    protected static ?string $model = EntreeStock::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-arrow-down-tray'; }
    public static function getNavigationGroup(): ?string { return 'Magasin'; }
    public static function getNavigationLabel(): string { return 'EntrÃ©es en stock'; }
    public static function getModelLabel(): string { return 'EntrÃ©e en stock'; }
    public static function getPluralModelLabel(): string { return 'EntrÃ©es en stock'; }
    public static function getNavigationSort(): ?int { return 3; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Bon de rÃ©ception')
                ->schema([
                    Forms\Components\TextInput::make('reference_bon')
                        ->label('RÃ©fÃ©rence bon')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->default(fn () => EntreeStock::genererReference()),
                    Forms\Components\DatePicker::make('date_reception')
                        ->required()->default(now()),
                    Forms\Components\Select::make('fournisseur_id')
                        ->label('Fournisseur')
                        ->relationship('fournisseur', 'raison_sociale', fn (Builder $query) => $query->actif())
                        ->preload()->searchable()->required(),
                    Forms\Components\TextInput::make('reference_livraison')
                        ->label('RÃ©f. bon de livraison'),
                    Forms\Components\Select::make('exercice_id')
                        ->label('Exercice')
                        ->relationship('exercice', 'annee')
                        ->default(fn () => \App\Models\Exercice::where('statut', 'ouvert')->latest('annee')->value('id'))
                        ->required(),
                    Forms\Components\Textarea::make('observation')->rows(2),
                ])->columns(2),

            Forms\Components\Section::make('Articles rÃ©ceptionnÃ©s')
                ->schema([
                    Forms\Components\Repeater::make('lignes')
                        ->relationship()
                        ->schema([
                            Forms\Components\Select::make('article_id')
                                ->label('Article')
                                ->relationship('article', 'designation', fn (Builder $query) => $query->actif())
                                ->preload()->searchable()->required()
                                ->columnSpan(3),
                            Forms\Components\TextInput::make('quantite')
                                ->label('QtÃ© reÃ§ue')
                                ->numeric()->required()->minValue(1)
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('prix_unitaire')
                                ->label('Prix unit. (FCFA)')
                                ->numeric()->required()->minValue(0)
                                ->columnSpan(1),
                            Forms\Components\Select::make('etat_reception')
                                ->label('Ã‰tat')
                                ->options([
                                    'conforme' => 'Conforme',
                                    'partiel' => 'Partiellement conforme',
                                    'non_conforme' => 'Non conforme',
                                ])
                                ->default('conforme')
                                ->required()
                                ->columnSpan(1),
                        ])
                        ->columns(6)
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
                Tables\Columns\TextColumn::make('date_reception')
                    ->label('Date')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('fournisseur.raison_sociale')
                    ->label('Fournisseur')->sortable(),
                Tables\Columns\TextColumn::make('lignes_count')
                    ->label('Nb articles')->counts('lignes'),
                Tables\Columns\TextColumn::make('user.nom')
                    ->label('Saisi par'),
                Tables\Columns\TextColumn::make('exercice.annee')
                    ->label('Exercice'),
            ])
            ->defaultSort('date_reception', 'desc')
            ->recordActions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEntreeStocks::route('/'),
            'create' => Pages\CreateEntreeStock::route('/create'),
            'edit' => Pages\EditEntreeStock::route('/{record}/edit'),
        ];
    }
}

