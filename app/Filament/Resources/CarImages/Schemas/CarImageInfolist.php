<?php

namespace App\Filament\Resources\CarImages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CarImageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id'),
                TextEntry::make('car.title')
                    ->label('Car'),
                ImageEntry::make('image_url')
                    ->label('Image'),
                TextEntry::make('image_path')
                    ->label('Path'),
                IconEntry::make('is_main')
                    ->label('Main')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
