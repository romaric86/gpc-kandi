<?php
namespace App\Filament\Resources\StockCarburantResource\Pages;
use App\Filament\Resources\StockCarburantResource;
use Filament\Resources\Pages\CreateRecord;
class CreateStockCarburant extends CreateRecord
{
    protected static string $resource = StockCarburantResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        return $data;
    }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

