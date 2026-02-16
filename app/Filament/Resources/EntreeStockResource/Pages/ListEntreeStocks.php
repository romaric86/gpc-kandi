<?php
namespace App\Filament\Resources\EntreeStockResource\Pages;
use App\Filament\Resources\EntreeStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListEntreeStocks extends ListRecords
{
    protected static string $resource = EntreeStockResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }
}

