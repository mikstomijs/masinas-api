<?php

namespace App\Filament\Resources\CarImages\Pages;

use App\Filament\Resources\CarImages\CarImageResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCarImage extends EditRecord
{
    protected static string $resource = CarImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
