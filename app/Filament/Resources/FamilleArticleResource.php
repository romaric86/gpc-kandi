<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FamilleArticleResource\Pages;
use App\Models\FamilleArticle;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FamilleArticleResource extends Resource
{
    protected static ?string $model = FamilleArticle::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-folder'; }
    public static function getNavigationGroup(): ?string { return 'Magasin'; }
    public static function getNavigationLabel(): string { return 'Familles d\'articles'; }
    public static function getModelLabel(): string { return 'Famille'; }
    public static function getPluralModelLabel(): string { return 'Familles d\'articles'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->required()->unique(ignoreRecord: true)->maxLength(20),
                    Forms\Components\TextInput::make('libelle')
                        ->label('LibellÃ©')->required()->maxLength(100),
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
                Tables\Columns\TextColumn::make('code')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('libelle')->label('LibellÃ©')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('articles_count')
                    ->label('Nb articles')->counts('articles')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFamilleArticles::route('/'),
            'create' => Pages\CreateFamilleArticle::route('/create'),
            'edit' => Pages\EditFamilleArticle::route('/{record}/edit'),
        ];
    }
}

