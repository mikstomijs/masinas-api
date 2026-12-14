<?php

namespace App\Filament\Resources\CarImages\Pages;

use App\Filament\Resources\CarImages\CarImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCarImages extends ListRecords
{
    protected static string $resource = CarImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
