<?php
namespace App\Filament\Resources\EntreeStockResource\Pages;
use App\Filament\Resources\EntreeStockResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditEntreeStock extends EditRecord
{
    protected static string $resource = EntreeStockResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

