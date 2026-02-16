<?php
namespace App\Filament\Resources\EntreeStockResource\Pages;
use App\Filament\Resources\EntreeStockResource;
use Filament\Resources\Pages\CreateRecord;
class CreateEntreeStock extends CreateRecord
{
    protected static string $resource = EntreeStockResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        return $data;
    }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

