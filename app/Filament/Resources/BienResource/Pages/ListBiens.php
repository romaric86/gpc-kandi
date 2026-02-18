<?php

namespace App\Filament\Resources\BienResource\Pages;

use App\Filament\Resources\BienResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBiens extends ListRecords
{
    protected static string $resource = BienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

            Actions\Action::make('pdf')
                ->label('PDF')
                ->icon('heroicon-o-printer')
                ->url(route('biens.pdf.form'))
                ->openUrlInNewTab(),
        ];
    }
}
