<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $models = [
            'Volkswagen' => ['Golf', 'Passat', 'Tiguan'],
            'Audi' => ['A4', 'A6', 'Q5'],
            'BMW' => ['320d', '520i', 'X5'],
            'Toyota' => ['Corolla', 'RAV4', 'Yaris'],
            'Mercedes-Benz' => ['C 200', 'E 220', 'GLC'],
            'Volvo' => ['S60', 'V70', 'XC60'],
            'Škoda' => ['Octavia', 'Superb', 'Kodiaq'],
            'Ford' => ['Focus', 'Mondeo', 'Kuga'],
        ];

        $brand = fake()->randomElement(array_keys($models));
        $model = fake()->randomElement($models[$brand]);
        $year = fake()->numberBetween(2000, (int) date('Y'));

        return [
            'title' => "{$brand} {$model} {$year}",
            'description' => fake()->paragraph(3),
            'brand' => $brand,
            'model' => $model,
            'year' => $year,
            'mileage' => fake()->numberBetween(0, 350000),
            'price' => fake()->numberBetween(500, 60000),
            'fuel' => fake()->randomElement(['Benzīns', 'Dīzelis']),
            'transmission' => fake()->randomElement(['Automātiskā', 'Manuālā']),
        ];
    }
}
