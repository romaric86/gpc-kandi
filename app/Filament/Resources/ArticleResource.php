<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\Textarea;
use Filament\Schemas\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-clipboard-document-list'; }
    public static function getNavigationGroup(): ?string { return 'Magasin'; }
    public static function getNavigationLabel(): string { return 'Articles'; }
    public static function getModelLabel(): string { return 'Article'; }
    public static function getPluralModelLabel(): string { return 'Articles'; }
    public static function getNavigationSort(): ?int { return 21; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Section::make('Identification')
                ->schema([
                    TextInput::make('code_article')
                        ->label('Code article')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(50)
                        ->placeholder('Auto-généré si vide'),
                    
                    TextInput::make('designation')
                        ->label('Désignation')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Ex: Rame papier A4 80g'),
                    
                    Select::make('famille_id')
                        ->label('Famille')
                        ->relationship('famille', 'libelle', fn (Builder $query) => $query->where('is_active', true))
                        ->preload()
                        ->searchable()
                        ->required()
                        ->createOptionForm([
                            TextInput::make('code')->required()->maxLength(10),
                            TextInput::make('libelle')->required()->maxLength(100),
                            Textarea::make('description'),
                        ]),
                    
                    TextInput::make('unite_mesure')
                        ->label('Unité de mesure')
                        ->required()
                        ->placeholder('Ex: Rame, Pièce, Boîte, Bidon')
                        ->datalist(['Rame', 'Pièce', 'Boîte', 'Bidon', 'Carton', 'Litre', 'Kg', 'Paquet']),
                ])->columns(2),

            Section::make('Stock et seuils')
                ->schema([
                    TextInput::make('stock_actuel')
                        ->label('Stock actuel')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->step(0.01),
                    
                    TextInput::make('stock_minimum')
                        ->label('Stock minimum (seuil alerte)')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->step(0.01)
                        ->helperText('Alerte générée si stock <= cette valeur'),
                    
                    TextInput::make('stock_maximum')
                        ->label('Stock maximum')
                        ->numeric()
                        ->minValue(0)
                        ->step(0.01)
                        ->helperText('Facultatif - Alerte surstockage si dépassé'),
                    
                    TextInput::make('prix_unitaire_moyen')
                        ->label('Prix unitaire moyen (CUMP)')
                        ->numeric()
                        ->prefix('FCFA')
                        ->default(0)
                        ->minValue(0)
                        ->step(0.01)
                        ->helperText('Calculé automatiquement lors des entrées'),
                ])->columns(2),

            Section::make('Détails')
                ->schema([
                    TextInput::make('emplacement')
                        ->label('Emplacement')
                        ->placeholder('Ex: Étagère A3, Rayonnage B2')
                        ->maxLength(100),
                    
                    Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->placeholder('Détails complémentaires sur l\'article'),
                    
                    Toggle::make('is_active')
                        ->label('Article actif')
                        ->default(true)
                        ->helperText('Un article inactif n\'apparaît plus dans les formulaires'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code_article')
                    ->label('Code')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                
                TextColumn::make('designation')
                    ->label('Désignation')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 40 ? $state : null;
                    }),
                
                TextColumn::make('famille.libelle')
                    ->label('Famille')
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                
                TextColumn::make('unite_mesure')
                    ->label('Unité')
                    ->badge()
                    ->color('info'),
                
                TextColumn::make('stock_actuel')
                    ->label('Stock')
                    ->numeric(2)
                    ->sortable()
                    ->badge()
                    ->color(function (Article $record): string {
                        return $record->statut_stock_color;
                    })
                    ->icon(function (Article $record): ?string {
                        return match ($record->statut_stock) {
                            'rupture' => 'heroicon-o-exclamation-triangle',
                            'critique' => 'heroicon-o-exclamation-circle',
                            'bas' => 'heroicon-o-exclamation-circle',
                            default => null,
                        };
                    }),
                
                TextColumn::make('stock_minimum')
                    ->label('Seuil min.')
                    ->numeric(2)
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('prix_unitaire_moyen')
                    ->label('CUMP')
                    ->numeric(0, '.', ' ')
                    ->suffix(' FCFA')
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('valeur_stock')
                    ->label('Valeur stock')
                    ->getStateUsing(fn (Article $record): float => $record->valeur_stock)
                    ->numeric(0, '.', ' ')
                    ->suffix(' FCFA')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('famille_id')
                    ->label('Famille')
                    ->relationship('famille', 'libelle')
                    ->multiple()
                    ->preload(),
                
                TernaryFilter::make('is_active')
                    ->label('Statut')
                    ->placeholder('Tous')
                    ->trueLabel('Actifs seulement')
                    ->falseLabel('Inactifs seulement'),
                
                Filter::make('en_alerte')
                    ->label('En alerte stock')
                    ->query(fn (Builder $query): Builder => $query->enAlerte())
                    ->toggle(),
                
                Filter::make('en_rupture')
                    ->label('En rupture')
                    ->query(fn (Builder $query): Builder => $query->enRupture())
                    ->toggle(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalDescription('Attention : supprimer cet article supprimera aussi son historique de mouvements.'),
            ])
            ->bulkActions([
                \Filament\Actions\DeleteBulkAction::make()
                    ->requiresConfirmation(),
            ])
            ->defaultSort('designation')
            ->emptyStateIcon('heroicon-o-clipboard-document-list')
            ->emptyStateHeading('Aucun article')
            ->emptyStateDescription('Commencez par créer votre premier article du magasin.');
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
        $count = static::getModel()::enAlerte()->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $count = static::getModel()::enAlerte()->count();
        return $count > 0 ? "{$count} article(s) en alerte stock" : null;
    }
}
