<?php
namespace App\Filament\Resources\StockCarburantResource\Pages;
use App\Filament\Resources\StockCarburantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListStockCarburants extends ListRecords
{
    protected static string $resource = StockCarburantResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }
}

