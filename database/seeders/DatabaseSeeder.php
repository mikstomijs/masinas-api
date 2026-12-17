<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Car::factory()->count(20)->create()->each(function (Car $car) {
            CarImage::factory()->for($car)->create(['is_main' => true]);
            CarImage::factory()->for($car)->count(fake()->numberBetween(1, 4))->create();
        });
    }
}
