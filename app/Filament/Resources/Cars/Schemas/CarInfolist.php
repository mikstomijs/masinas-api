<?php

namespace App\Filament\Resources\Cars\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CarInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('description')
                    ->columnSpanFull(),
                TextEntry::make('brand'),
                TextEntry::make('model'),
                TextEntry::make('year'),
                TextEntry::make('price')
                    ->money('EUR'),
                TextEntry::make('mileage')
                    ->suffix(' km'),
                TextEntry::make('fuel'),
                TextEntry::make('transmission'),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
