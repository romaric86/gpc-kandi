<?php
namespace App\Filament\Resources\SortieStockResource\Pages;
use App\Filament\Resources\SortieStockResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditSortieStock extends EditRecord
{
    protected static string $resource = SortieStockResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

