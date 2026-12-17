<?php

namespace App\Filament\Resources\CarImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CarImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('car_id')
                    ->label('Car')
                    ->relationship('car', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                FileUpload::make('image_path')
                    ->label('Image')
                    ->disk('public')
                    ->directory('cars')
                    ->image()
                    ->required(),
                Toggle::make('is_main')
                    ->label('Main image'),
            ]);
    }
}
