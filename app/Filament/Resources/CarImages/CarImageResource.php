<?php

namespace App\Filament\Resources\CarImages;

use App\Filament\Resources\CarImages\Pages\CreateCarImage;
use App\Filament\Resources\CarImages\Pages\EditCarImage;
use App\Filament\Resources\CarImages\Pages\ListCarImages;
use App\Filament\Resources\CarImages\Pages\ViewCarImage;
use App\Filament\Resources\CarImages\Schemas\CarImageForm;
use App\Filament\Resources\CarImages\Schemas\CarImageInfolist;
use App\Filament\Resources\CarImages\Tables\CarImagesTable;
use App\Models\CarImage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CarImageResource extends Resource
{
    protected static ?string $model = CarImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CarImageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CarImageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CarImagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCarImages::route('/'),
            'create' => CreateCarImage::route('/create'),
            'view' => ViewCarImage::route('/{record}'),
            'edit' => EditCarImage::route('/{record}/edit'),
        ];
    }
}
