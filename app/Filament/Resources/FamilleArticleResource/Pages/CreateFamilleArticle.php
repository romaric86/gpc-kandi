<?php
namespace App\Filament\Resources\FamilleArticleResource\Pages;
use App\Filament\Resources\FamilleArticleResource;
use Filament\Resources\Pages\CreateRecord;
class CreateFamilleArticle extends CreateRecord
{
    protected static string $resource = FamilleArticleResource::class;
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}

