<?php

namespace App\Filament\Resources;

use App\Enums\EtatBienEnum;
use App\Enums\EtatImmatEnum;
use App\Enums\ModeRenouvellementEnum;
use App\Enums\NatureEnum;
use App\Filament\Resources\BienResource\Pages;
use App\Models\Bien;
use App\Models\Categorie;
use App\Models\Service;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class BienResource extends Resource
{
    protected static ?string $model = Bien::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-cube';
    }

    public static function getNavigationGroup(): ?string { return 'Patrimoine'; }
    public static function getNavigationLabel(): string { return 'Biens'; }
    public static function getModelLabel(): string { return 'Bien'; }
    public static function getPluralModelLabel(): string { return 'Biens'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            \Filament\Schemas\Components\Section::make('Identification du bien')
                ->schema([
                    Forms\Components\Select::make('categorie_id')
                        ->label('Catégorie')
                        ->relationship('categorie', 'libelle', fn (Builder $query) => $query->actif())
                        ->preload()
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (\Filament\Schemas\Components\Utilities\Set $set, $state): void {
                            if (! $state) {
                                return;
                            }

                            $cat = Categorie::find($state);
                            if (! $cat) {
                                return;
                            }

                            $set('duree_amortissement', $cat->duree_amortissement);
                            $set('code_inventaire', Bien::genererCodeInventaire($cat));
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

                    // Service affecté : dynamique + création service (avec génération code unique)
                    Forms\Components\Select::make('service_id')
                        ->label('Service affecté')
                        ->relationship(
                            name: 'service',
                            titleAttribute: 'nom',
                            modifyQueryUsing: fn (Builder $query) => $query->orderBy('nom')
                        )
                        ->getOptionLabelFromRecordUsing(function ($record): string {
                            $label = $record->nom ?? 'Service';
                            if (isset($record->is_active) && (int) $record->is_active === 0) {
                                $label .= ' (Inactif)';
                            }
                            return $label;
                        })
                        ->searchable()
                        ->preload()
                        ->required()
                        ->createOptionForm([
                            Forms\Components\TextInput::make('nom')
                                ->label('Nom du service')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\Toggle::make('is_active')
                                ->label('Actif')
                                ->default(true),
                        ])
                        ->createOptionUsing(function (array $data) {
                            $nom = trim((string) ($data['nom'] ?? ''));

                            if ($nom === '') {
                                throw new \RuntimeException('Le nom du service est requis.');
                            }

                            // éviter doublons (nom)
                            $existing = Service::whereRaw('LOWER(nom) = ?', [mb_strtolower($nom)])->first();
                            if ($existing) {
                                return $existing->getKey();
                            }

                            // générer un code unique (code NOT NULL + unique en BDD)
                            $raw = preg_replace('/[^A-Za-z0-9]+/', '', $nom);
                            $baseCode = Str::upper(Str::substr($raw, 0, 6));
                            $baseCode = $baseCode !== '' ? $baseCode : 'SRV';

                            $code = $baseCode;
                            $i = 1;
                            while (Service::where('code', $code)->exists()) {
                                $code = $baseCode . $i;
                                $i++;
                            }

                            $service = Service::create([
                                'nom' => $nom,
                                'code' => $code,
                                'is_active' => (bool) ($data['is_active'] ?? true),
                            ]);

                            return $service->getKey();
                        }),
                ])->columns(2),

            \Filament\Schemas\Components\Section::make('Détails techniques')
                ->schema([
                    Forms\Components\TextInput::make('marque')->maxLength(100),
                    Forms\Components\TextInput::make('modele')->label('Modèle')->maxLength(100),
                    Forms\Components\TextInput::make('numero_serie')->label('N° série / Châssis')->maxLength(100),
                    Forms\Components\TextInput::make('cle_licence')
                        ->label('Clé de licence')
                        ->maxLength(255)
                        ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => static::getNature($get) === NatureEnum::IMMATERIEL),
                ])->columns(2),

            \Filament\Schemas\Components\Section::make('Valeur et amortissement')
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

            \Filament\Schemas\Components\Section::make('État du bien')
                ->schema([
                    Forms\Components\Select::make('etat')
                        ->label('État actuel')
                        ->options(function (\Filament\Schemas\Components\Utilities\Get $get) {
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
                        ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => static::getNature($get) === NatureEnum::IMMATERIEL),

                    Forms\Components\Select::make('mode_renouvellement')
                        ->options(ModeRenouvellementEnum::class)
                        ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => static::getNature($get) === NatureEnum::IMMATERIEL),
                ])->columns(3),

            \Filament\Schemas\Components\Section::make('Informations complémentaires')
                ->schema([
                    Forms\Components\Select::make('exercice_id')
                        ->label('Exercice')
                        ->relationship(
                            name: 'exercice',
                            titleAttribute: 'annee',
                            modifyQueryUsing: fn (Builder $query) => $query->orderByDesc('annee')
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->default(fn () => \App\Models\Exercice::query()
                            ->where('statut', 'ouvert')
                            ->orderByDesc('annee')
                            ->value('id')
                        ),

                    Forms\Components\Textarea::make('observation')
                        ->rows(2)
                        ->maxLength(1000),
                ])->columns(1),
        ]);
    }

    protected static function getNature(\Filament\Schemas\Components\Utilities\Get $get): ?NatureEnum
    {
        $catId = $get('categorie_id');
        if (! $catId) {
            return null;
        }

        $nature = Categorie::find($catId)?->nature;

        return $nature instanceof NatureEnum ? $nature : NatureEnum::tryFrom($nature);
    }

    protected static function natureLabel(mixed $state): string
    {
        $enum = $state instanceof NatureEnum ? $state : NatureEnum::tryFrom($state);
        return $enum?->label() ?? (string) $state;
    }

    protected static function natureColor(mixed $state): string
    {
        $enum = $state instanceof NatureEnum ? $state : NatureEnum::tryFrom($state);
        return $enum?->color() ?? 'gray';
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
                    ->formatStateUsing(fn ($state) => static::natureLabel($state))
                    ->color(fn ($state) => static::natureColor($state)),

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
                Tables\Filters\SelectFilter::make('exercice_id')
                    ->label('Exercice')
                    ->relationship('exercice', 'annee'),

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
            ->recordActions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\DeleteBulkAction::make(),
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

