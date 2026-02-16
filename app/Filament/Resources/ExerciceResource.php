<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExerciceResource\Pages;
use App\Enums\StatutExerciceEnum;
use App\Models\Exercice;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExerciceResource extends Resource
{
    protected static ?string $model = Exercice::class;

    public static function getNavigationIcon(): ?string { return 'heroicon-o-calendar-days'; }
    public static function getNavigationGroup(): ?string { return 'Administration'; }
    public static function getNavigationLabel(): string { return 'Exercices'; }
    public static function getModelLabel(): string { return 'Exercice'; }
    public static function getPluralModelLabel(): string { return 'Exercices'; }
    public static function getNavigationSort(): ?int { return 5; }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('annee')
                        ->label('AnnÃ©e')->required()->numeric()
                        ->unique(ignoreRecord: true)
                        ->default(now()->year),
                    Forms\Components\DatePicker::make('date_debut')
                        ->label('Date dÃ©but')->required(),
                    Forms\Components\DatePicker::make('date_fin')
                        ->label('Date fin')->required(),
                    Forms\Components\Select::make('statut')
                        ->options(StatutExerciceEnum::class)
                        ->default('ouvert')->required(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('annee')
                    ->label('AnnÃ©e')->sortable(),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('DÃ©but')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Fin')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('statut')
                    ->badge()
                    ->formatStateUsing(fn (StatutExerciceEnum $state) => $state->label())
                    ->color(fn (StatutExerciceEnum $state) => $state->color()),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExercices::route('/'),
            'create' => Pages\CreateExercice::route('/create'),
            'edit' => Pages\EditExercice::route('/{record}/edit'),
        ];
    }
}

