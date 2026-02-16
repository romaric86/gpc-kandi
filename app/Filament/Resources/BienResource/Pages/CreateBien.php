<?php
namespace App\Filament\Resources\BienResource\Pages;
use App\Filament\Resources\BienResource;
use Filament\Resources\Pages\CreateRecord;
class CreateBien extends CreateRecord
{
    protected static string $resource = BienResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

