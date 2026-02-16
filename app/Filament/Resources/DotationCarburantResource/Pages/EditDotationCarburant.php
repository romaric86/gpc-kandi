<?php
namespace App\Filament\Resources\DotationCarburantResource\Pages;
use App\Filament\Resources\DotationCarburantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditDotationCarburant extends EditRecord
{
    protected static string $resource = DotationCarburantResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

