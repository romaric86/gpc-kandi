<?php
namespace App\Filament\Resources\DotationCarburantResource\Pages;
use App\Filament\Resources\DotationCarburantResource;
use Filament\Resources\Pages\CreateRecord;
class CreateDotationCarburant extends CreateRecord
{
    protected static string $resource = DotationCarburantResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        return $data;
    }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

