<?php
namespace App\Filament\Resources\FamilleArticleResource\Pages;
use App\Filament\Resources\FamilleArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditFamilleArticle extends EditRecord
{
    protected static string $resource = FamilleArticleResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

