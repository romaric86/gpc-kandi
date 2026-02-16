<?php
namespace App\Filament\Resources\DotationCarburantResource\Pages;
use App\Filament\Resources\DotationCarburantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListDotationCarburants extends ListRecords
{
    protected static string $resource = DotationCarburantResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }
}

