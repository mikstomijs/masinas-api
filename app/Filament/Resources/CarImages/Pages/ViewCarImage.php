<?php

namespace App\Filament\Resources\CarImages\Pages;

use App\Filament\Resources\CarImages\CarImageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCarImage extends ViewRecord
{
    protected static string $resource = CarImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
