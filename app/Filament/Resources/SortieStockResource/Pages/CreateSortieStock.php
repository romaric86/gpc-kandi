<?php
namespace App\Filament\Resources\SortieStockResource\Pages;
use App\Filament\Resources\SortieStockResource;
use Filament\Resources\Pages\CreateRecord;
class CreateSortieStock extends CreateRecord
{
    protected static string $resource = SortieStockResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        return $data;
    }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

