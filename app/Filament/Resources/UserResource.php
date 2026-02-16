<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Enums\RoleEnum;
use App\Models\User;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    public static function getNavigationIcon(): ?string { return 'heroicon-o-user-circle'; }

    public static function getNavigationGroup(): ?string { return 'Administration'; }
    public static function getNavigationLabel(): string { return 'Utilisateurs'; }
    public static function getModelLabel(): string { return 'Utilisateur'; }
    public static function getNavigationSort(): ?int { return 10; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make('Compte utilisateur')
                ->schema([
                    Forms\Components\TextInput::make('nom')
                        ->required()->maxLength(100),
                    Forms\Components\TextInput::make('prenom')
                        ->label('PrÃ©nom')->required()->maxLength(100),
                    Forms\Components\TextInput::make('email')
                        ->email()->required()
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('password')
                        ->label('Mot de passe')
                        ->password()
                        ->dehydrateStateUsing(fn ($state) => $state ? Hash::make($state) : null)
                        ->dehydrated(fn ($state) => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->minLength(8)
                        ->helperText('Min 8 car., 1 majuscule, 1 chiffre, 1 spÃ©cial'),
                    Forms\Components\Select::make('role')
                        ->options(RoleEnum::class)
                        ->required(),
                    Forms\Components\Select::make('service_id')
                        ->label('Service')
                        ->relationship('service', 'nom', fn (Builder $query) => $query->actif())
                        ->preload()->searchable(),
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
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('role')
                    ->badge()
                    ->formatStateUsing(fn (RoleEnum $state) => $state->label())
                    ->color(fn (RoleEnum $state) => $state->color()),
                Tables\Columns\TextColumn::make('service.nom')->label('Service'),
                Tables\Columns\IconColumn::make('is_active')->label('Actif')->boolean(),
                Tables\Columns\TextColumn::make('last_login_at')
                    ->label('DerniÃ¨re connexion')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')->options(RoleEnum::class),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

