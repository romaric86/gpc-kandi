<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required(),
                TextInput::make('prefixe_code')
                    ->required(),
                Toggle::make('est_amortissable')
                    ->required(),
                TextInput::make('duree_amortissement_ans')
                    ->required()
                    ->numeric()
                    ->default(5),
            ]);
    }
}

