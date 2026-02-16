<?php
namespace App\Filament\Resources\FamilleArticleResource\Pages;
use App\Filament\Resources\FamilleArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListFamilleArticles extends ListRecords
{
    protected static string $resource = FamilleArticleResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }
}

