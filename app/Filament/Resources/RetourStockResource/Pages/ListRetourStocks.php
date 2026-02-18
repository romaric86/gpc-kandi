<?php

namespace App\Filament\Resources\RetourStockResource\Pages;

use App\Filament\Resources\RetourStockResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListRetourStocks extends ListRecords
{
    protected static string $resource = RetourStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
