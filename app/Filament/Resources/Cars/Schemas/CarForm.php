<?php

namespace App\Filament\Resources\Cars\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('brand')
                    ->required()
                    ->maxLength(255),
                TextInput::make('model')
                    ->required()
                    ->maxLength(255),
                TextInput::make('year')
                    ->required()
                    ->numeric()
                    ->minValue(1900)
                    ->maxValue((int) date('Y') + 1),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01),
                TextInput::make('mileage')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->suffix('km'),
                Select::make('fuel')
                    ->required()
                    ->options([
                        'Benzīns' => 'Benzīns',
                        'Dīzelis' => 'Dīzelis',
                    ]),
                Select::make('transmission')
                    ->required()
                    ->options([
                        'Automātiskā' => 'Automātiskā',
                        'Manuālā' => 'Manuālā',
                    ]),
            ]);
    }
}
