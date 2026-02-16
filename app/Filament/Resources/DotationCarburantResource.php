<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DotationCarburantResource\Pages;
use App\Enums\TypeCarburantEnum;
use App\Enums\TypeCompteurEnum;
use App\Models\Bien;
use App\Models\Categorie;
use App\Models\DotationCarburant;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DotationCarburantResource extends Resource
{
    protected static ?string $model = DotationCarburant::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-fire'; }
    public static function getNavigationGroup(): ?string { return 'Carburant'; }
    public static function getNavigationLabel(): string { return 'Dotations'; }
    public static function getModelLabel(): string { return 'Dotation'; }
    public static function getPluralModelLabel(): string { return 'Dotations Carburant'; }
    public static function getNavigationSort(): ?int { return 2; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Distribution de carburant')
                ->schema([
                    Forms\Components\Select::make('bien_id')
                        ->label('Engin motorisÃ©')
                        ->options(function () {
                            return Bien::whereHas('categorie', fn ($q) => $q->where('nature', 'motorise'))
                                ->with('categorie')
                                ->get()
                                ->mapWithKeys(fn ($b) => [$b->id => "{$b->code_inventaire} - {$b->designation}"]);
                        })
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                            if ($state) {
                                $bien = Bien::with('categorie')->find($state);
                                if ($bien && $bien->categorie) {
                                    $typeCompteur = $bien->categorie->type_compteur?->value;
                                    $set('_type_compteur', $typeCompteur);
                                }
                            }
                        }),
                    Forms\Components\Select::make('type_carburant')
                        ->options(TypeCarburantEnum::class)
                        ->required(),
                    Forms\Components\TextInput::make('quantite')
                        ->label('QuantitÃ© (litres/tickets)')
                        ->required()
                        ->numeric()
                        ->minValue(1),
                    Forms\Components\DatePicker::make('date_dotation')
                        ->required()
                        ->default(now()),
                    Forms\Components\Select::make('personnel_id')
                        ->label('Conducteur / Responsable')
                        ->relationship('personnel', 'nom', fn (Builder $query) => $query->actif())
                        ->preload()
                        ->searchable()
                        ->required(),
                ])->columns(2),

            Forms\Components\Section::make('RelevÃ©s compteurs')
                ->schema([
                    Forms\Components\TextInput::make('kilometrage')
                        ->label('KilomÃ©trage actuel')
                        ->numeric()
                        ->suffix('km')
                        ->helperText('Pour vÃ©hicules et motos'),
                    Forms\Components\TextInput::make('compteur_horaire')
                        ->label('Compteur horaire')
                        ->numeric()
                        ->suffix('h')
                        ->helperText('Pour groupes Ã©lectrogÃ¨nes'),
                    Forms\Components\TextInput::make('heures_utilisation')
                        ->label('Heures d\'utilisation estimÃ©es')
                        ->numeric()
                        ->suffix('h')
                        ->helperText('Pour engins sans compteur'),
                ])->columns(3),

            Forms\Components\Section::make('Informations complÃ©mentaires')
                ->schema([
                    Forms\Components\Select::make('exercice_id')
                        ->label('Exercice')
                        ->relationship('exercice', 'annee')
                        ->default(fn () => \App\Models\Exercice::where('statut', 'ouvert')->latest('annee')->value('id'))
                        ->required(),
                    Forms\Components\Textarea::make('observation')
                        ->rows(2),
                ])->columns(1),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date_dotation')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('bien.designation')
                    ->label('Engin')
                    ->limit(30)
                    ->searchable(),
                Tables\Columns\TextColumn::make('bien.categorie.libelle')
                    ->label('CatÃ©gorie')
                    ->badge(),
                Tables\Columns\TextColumn::make('type_carburant')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (TypeCarburantEnum $state) => $state->label())
                    ->color(fn (TypeCarburantEnum $state) => $state->color()),
                Tables\Columns\TextColumn::make('quantite')
                    ->label('QtÃ©')
                    ->numeric(0)
                    ->sortable(),
                Tables\Columns\TextColumn::make('kilometrage')
                    ->label('Km')
                    ->numeric(0)
                    ->placeholder('â€”'),
                Tables\Columns\TextColumn::make('compteur_horaire')
                    ->label('Heures')
                    ->numeric(0)
                    ->placeholder('â€”'),
                Tables\Columns\TextColumn::make('personnel.nom')
                    ->label('Conducteur'),
            ])
            ->defaultSort('date_dotation', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type_carburant')
                    ->options(TypeCarburantEnum::class),
                Tables\Filters\SelectFilter::make('bien_id')
                    ->label('Engin')
                    ->relationship('bien', 'designation'),
            ])
            ->recordActions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDotationCarburants::route('/'),
            'create' => Pages\CreateDotationCarburant::route('/create'),
            'edit' => Pages\EditDotationCarburant::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereMonth('date_dotation', now()->month)->count() ?: null;
    }
}

