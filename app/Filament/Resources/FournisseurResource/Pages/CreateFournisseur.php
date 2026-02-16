<?php
namespace App\Filament\Resources\FournisseurResource\Pages;
use App\Filament\Resources\FournisseurResource;
use Filament\Resources\Pages\CreateRecord;
class CreateFournisseur extends CreateRecord
{
    protected static string $resource = FournisseurResource::class;
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

