<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-clipboard-document-list'; }
    public static function getNavigationGroup(): ?string { return 'Magasin'; }
    public static function getNavigationLabel(): string { return 'Articles'; }
    public static function getModelLabel(): string { return 'Article'; }
    public static function getPluralModelLabel(): string { return 'Articles'; }
    public static function getNavigationSort(): ?int { return 2; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Identification')
                ->schema([
                    Forms\Components\TextInput::make('code_article')
                        ->label('Code article')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(50),
                    Forms\Components\TextInput::make('designation')
                        ->label('DÃ©signation')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('famille_id')
                        ->label('Famille')
                        ->relationship('famille', 'libelle', fn (Builder $query) => $query->actif())
                        ->preload()->searchable()->required(),
                    Forms\Components\TextInput::make('unite_mesure')
                        ->label('UnitÃ© de mesure')
                        ->required()
                        ->placeholder('Ex: Rame, PiÃ¨ce, BoÃ®te, Bidon'),
                ])->columns(2),

            Forms\Components\Section::make('Stock et seuils')
                ->schema([
                    Forms\Components\TextInput::make('stock_actuel')
                        ->label('Stock actuel')
                        ->numeric()->default(0),
                    Forms\Components\TextInput::make('stock_minimum')
                        ->label('Stock minimum (seuil alerte)')
                        ->numeric()->default(0),
                    Forms\Components\TextInput::make('stock_maximum')
                        ->label('Stock maximum')
                        ->numeric(),
                    Forms\Components\TextInput::make('prix_unitaire_moyen')
                        ->label('Prix unitaire moyen (CUMP)')
                        ->numeric()->prefix('FCFA')->default(0),
                ])->columns(2),

            Forms\Components\Section::make('DÃ©tails')
                ->schema([
                    Forms\Components\TextInput::make('emplacement')
                        ->placeholder('Ex: Ã‰tagÃ¨re A3'),
                    Forms\Components\Textarea::make('description')->rows(2),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code_article')
                    ->label('Code')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('designation')
                    ->label('DÃ©signation')->searchable()->sortable()->limit(35),
                Tables\Columns\TextColumn::make('famille.libelle')
                    ->label('Famille')->sortable(),
                Tables\Columns\TextColumn::make('unite_mesure')
                    ->label('UnitÃ©'),
                Tables\Columns\TextColumn::make('stock_actuel')
                    ->label('Stock')
                    ->numeric(0)
                    ->sortable()
                    ->color(fn (Article $record) => $record->statut_stock_color),
                Tables\Columns\TextColumn::make('stock_minimum')
                    ->label('Seuil min')
                    ->numeric(0),
                Tables\Columns\TextColumn::make('prix_unitaire_moyen')
                    ->label('CUMP (FCFA)')
                    ->numeric(0, ',', '.')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('famille_id')
                    ->label('Famille')
                    ->relationship('famille', 'libelle'),
                Tables\Filters\TernaryFilter::make('is_active')->label('Statut'),
                Tables\Filters\Filter::make('en_alerte')
                    ->label('En alerte stock')
                    ->query(fn (Builder $query) => $query->enAlerte()),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::enAlerte()->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}

