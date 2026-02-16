<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonnelResource\Pages;
use App\Models\Personnel;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PersonnelResource extends Resource
{
    protected static ?string $model = Personnel::class;
    public static function getNavigationIcon(): ?string { return 'heroicon-o-users'; }

    public static function getNavigationGroup(): ?string { return 'Administration'; }
    public static function getNavigationLabel(): string { return 'Personnel'; }
    public static function getModelLabel(): string { return 'Agent'; }
    public static function getPluralModelLabel(): string { return 'Personnel'; }
    public static function getNavigationSort(): ?int { return 3; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Informations de l\'agent')
                ->schema([
                    Forms\Components\TextInput::make('nom')
                        ->required()->maxLength(100),
                    Forms\Components\TextInput::make('prenom')
                        ->label('PrÃ©nom')
                        ->required()->maxLength(100),
                    Forms\Components\Select::make('service_id')
                        ->label('Service')
                        ->relationship('service', 'nom', fn (Builder $query) => $query->actif())
                        ->preload()->searchable()->required(),
                    Forms\Components\TextInput::make('fonction')
                        ->maxLength(100)->placeholder('Ex: Chauffeur, SecrÃ©taire'),
                    Forms\Components\TextInput::make('telephone')
                        ->tel()->maxLength(20),
                    Forms\Components\TextInput::make('email')
                        ->email()->maxLength(255),
                    Forms\Components\Toggle::make('is_conducteur')
                        ->label('Est conducteur')
                        ->helperText('ApparaÃ®tra dans les dotations carburant'),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prenom')->label('PrÃ©nom')->searchable(),
                Tables\Columns\TextColumn::make('service.nom')->label('Service')->sortable(),
                Tables\Columns\TextColumn::make('fonction')->searchable(),
                Tables\Columns\TextColumn::make('telephone'),
                Tables\Columns\IconColumn::make('is_conducteur')->label('Conducteur')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Actif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('service_id')
                    ->label('Service')->relationship('service', 'nom'),
                Tables\Filters\TernaryFilter::make('is_conducteur')->label('Conducteurs'),
                Tables\Filters\TernaryFilter::make('is_active')->label('Statut'),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonnels::route('/'),
            'create' => Pages\CreatePersonnel::route('/create'),
            'edit' => Pages\EditPersonnel::route('/{record}/edit'),
        ];
    }
}

