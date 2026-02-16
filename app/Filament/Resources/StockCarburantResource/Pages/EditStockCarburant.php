<?php
namespace App\Filament\Resources\StockCarburantResource\Pages;
use App\Filament\Resources\StockCarburantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditStockCarburant extends EditRecord
{
    protected static string $resource = StockCarburantResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

