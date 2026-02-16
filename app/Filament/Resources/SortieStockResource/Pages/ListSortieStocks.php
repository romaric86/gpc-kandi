<?php
namespace App\Filament\Resources\SortieStockResource\Pages;
use App\Filament\Resources\SortieStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListSortieStocks extends ListRecords
{
    protected static string $resource = SortieStockResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }
}

