<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BienResource\Pages;
use App\Enums\EtatBienEnum;
use App\Enums\EtatImmatEnum;
use App\Enums\ModeRenouvellementEnum;
use App\Enums\NatureEnum;
use App\Models\Bien;
use App\Models\Categorie;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BienResource extends Resource
{
    protected static ?string $model = Bien::class;
    public static function getNavigationIcon(): ?string { return 'heroicon-o-cube'; }

    public static function getNavigationGroup(): ?string { return 'Patrimoine'; }
    public static function getNavigationLabel(): string { return 'Biens'; }
    public static function getModelLabel(): string { return 'Bien'; }
    public static function getPluralModelLabel(): string { return 'Biens'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Identification du bien')
                ->schema([
                    Forms\Components\Select::make('categorie_id')
                        ->label('Catégorie')
                        ->relationship('categorie', 'libelle', fn (Builder $query) => $query->actif())
                        ->preload()
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                            if ($state) {
                                $cat = Categorie::find($state);
                                if ($cat) {
                                    $set('duree_amortissement', $cat->duree_amortissement);
                                    $code = Bien::genererCodeInventaire($cat);
                                    $set('code_inventaire', $code);
                                }
                            }
                        }),
                    Forms\Components\TextInput::make('code_inventaire')
                        ->label('Code inventaire')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(50)
                        ->helperText('Format: KND-ANNÉE-CAT-NUM'),
                    Forms\Components\TextInput::make('designation')
                        ->label('Désignation')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Ex: Ordinateur HP ProBook 450'),
                    Forms\Components\Select::make('service_id')
                        ->label('Service affecté')
                        ->relationship('service', 'nom', fn (Builder $query) => $query->actif())
                        ->preload()
                        ->searchable()
                        ->required(),
                ])->columns(2),

            Forms\Components\Section::make('Détails techniques')
                ->schema([
                    Forms\Components\TextInput::make('marque')
                        ->maxLength(100),
                    Forms\Components\TextInput::make('modele')
                        ->label('Modèle')
                        ->maxLength(100),
                    Forms\Components\TextInput::make('numero_serie')
                        ->label('N° série / Châssis')
                        ->maxLength(100),
                    Forms\Components\TextInput::make('cle_licence')
                        ->label('Clé de licence')
                        ->maxLength(255)
                        ->visible(fn (Forms\Get $get) => static::getNature($get) === NatureEnum::IMMATERIEL),
                ])->columns(2),

            Forms\Components\Section::make('Valeur et amortissement')
                ->schema([
                    Forms\Components\DatePicker::make('date_acquisition')
                        ->label('Date d\'acquisition')
                        ->required()
                        ->default(now()),
                    Forms\Components\TextInput::make('valeur_acquisition')
                        ->label('Valeur d\'acquisition (FCFA)')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('FCFA'),
                    Forms\Components\TextInput::make('duree_amortissement')
                        ->label('Durée amortissement (années)')
                        ->numeric()
                        ->minValue(1)
                        ->helperText('Héritée de la catégorie, modifiable'),
                ])->columns(3),

            Forms\Components\Section::make('État du bien')
                ->schema([
                    Forms\Components\Select::make('etat')
                        ->label('État actuel')
                        ->options(function (Forms\Get $get) {
                            $nature = static::getNature($get);
                            if ($nature === NatureEnum::IMMATERIEL) {
                                return collect(EtatImmatEnum::cases())
                                    ->mapWithKeys(fn ($e) => [$e->value => $e->label()]);
                            }
                            return collect(EtatBienEnum::cases())
                                ->mapWithKeys(fn ($e) => [$e->value => $e->label()]);
                        })
                        ->required()
                        ->default('bon'),
                    Forms\Components\DatePicker::make('date_expiration')
                        ->label('Date d\'expiration')
                        ->visible(fn (Forms\Get $get) => static::getNature($get) === NatureEnum::IMMATERIEL),
                    Forms\Components\Select::make('mode_renouvellement')
                        ->options(ModeRenouvellementEnum::class)
                        ->visible(fn (Forms\Get $get) => static::getNature($get) === NatureEnum::IMMATERIEL),
                ])->columns(3),

            Forms\Components\Section::make('Informations complémentaires')
                ->schema([
                    Forms\Components\Select::make('exercice_id')
                        ->label('Exercice')
                        ->relationship('exercice', 'annee')
                        ->default(fn () => \App\Models\Exercice::where('statut', 'ouvert')->latest('annee')->value('id'))
                        ->required(),
                    Forms\Components\Textarea::make('observation')
                        ->rows(2)
                        ->maxLength(1000),
                ])->columns(1),
        ]);
    }

    protected static function getNature(Forms\Get $get): ?NatureEnum
    {
        $catId = $get('categorie_id');
        if (!$catId) return null;
        return Categorie::find($catId)?->nature;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code_inventaire')
                    ->label('Code')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('designation')
                    ->label('Désignation')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('categorie.libelle')
                    ->label('Catégorie')
                    ->sortable(),
                Tables\Columns\TextColumn::make('categorie.nature')
                    ->label('Nature')
                    ->badge()
                    ->formatStateUsing(fn ($state) => NatureEnum::tryFrom($state)?->label() ?? $state)
                    ->color(fn ($state) => NatureEnum::tryFrom($state)?->color() ?? 'gray'),
                Tables\Columns\TextColumn::make('service.nom')
                    ->label('Service')
                    ->sortable(),
                Tables\Columns\TextColumn::make('etat')
                    ->label('État')
                    ->badge()
                    ->formatStateUsing(fn (Bien $record) => $record->getEtatLabel())
                    ->color(fn (Bien $record) => $record->getEtatColor()),
                Tables\Columns\TextColumn::make('valeur_acquisition')
                    ->label('Valeur (FCFA)')
                    ->numeric(0, ',', '.')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_acquisition')
                    ->label('Acquisition')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('categorie_id')
                    ->label('Catégorie')
                    ->relationship('categorie', 'libelle'),
                Tables\Filters\SelectFilter::make('service_id')
                    ->label('Service')
                    ->relationship('service', 'nom'),
                Tables\Filters\SelectFilter::make('etat')
                    ->options(
                        collect(EtatBienEnum::cases())
                            ->merge(EtatImmatEnum::cases())
                            ->mapWithKeys(fn ($e) => [$e->value => $e->label()])
                    ),
                Tables\Filters\SelectFilter::make('nature')
                    ->label('Nature')
                    ->options(NatureEnum::class)
                    ->query(function (Builder $query, array $data) {
                        if ($data['value'] ?? null) {
                            $query->whereHas('categorie', fn ($q) => $q->where('nature', $data['value']));
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBiens::route('/'),
            'create' => Pages\CreateBien::route('/create'),
            'edit' => Pages\EditBien::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::actif()->count() ?: null;
    }
}
