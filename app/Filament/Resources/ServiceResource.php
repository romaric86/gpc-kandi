<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;
    public static function getNavigationIcon(): ?string { return 'heroicon-o-building-office-2'; }

    public static function getNavigationGroup(): ?string { return 'Administration'; }
    public static function getNavigationLabel(): string { return 'Services'; }
    public static function getModelLabel(): string { return 'Service'; }
    public static function getPluralModelLabel(): string { return 'Services'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Informations du service')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(20)
                        ->placeholder('Ex: SG, DAF, ST'),
                    Forms\Components\TextInput::make('nom')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Ex: SecrÃ©tariat GÃ©nÃ©ral'),
                    Forms\Components\TextInput::make('responsable')
                        ->maxLength(255)
                        ->placeholder('Nom du responsable'),
                    Forms\Components\TextInput::make('localisation')
                        ->maxLength(255)
                        ->placeholder('Ex: BÃ¢timent A, 1er Ã©tage'),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')
                        ->default(true),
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
                Tables\Columns\TextColumn::make('nom')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('responsable')
                    ->searchable(),
                Tables\Columns\TextColumn::make('localisation'),
                Tables\Columns\TextColumn::make('biens_count')
                    ->label('Nb biens')
                    ->counts('biens')
                    ->sortable(),
                Tables\Columns\TextColumn::make('personnel_count')
                    ->label('Personnel')
                    ->counts('personnel')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Statut')
                    ->trueLabel('Actifs')
                    ->falseLabel('Inactifs'),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}

