<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        return [
            'user_id' => User::factory(),
            'make' => fake()->randomElement([
                'Toyota',
                'Honda',
                'Ford',
                'BMW',
                'Hyundai',
                'Tesla',
                'Kia',
                'Nissan',
                'Chevrolet',
                'Volkswagen',
            ]),
            'model' => fake()->randomElement([
                'Civic',
                'Camry',
                'Corolla',
                'Accord',
                'Model 3',
                'Model Y',
                'Sonata',
                'Altima',
                'Cruze',
                'Tiguan',
            ]),
            'year' => fake()->numberBetween(2005, (int) date('Y') + 1),
            'color' => fake()->safeColorName(),
            'registration_number' => Str::upper(fake()->bothify('??##??####')),
            'vin' => Str::upper(Str::random(17)),
            'mileage' => fake()->numberBetween(0, 220000),
            'price' => fake()->randomFloat(2, 2500, 95000),
            'fuel_type' => fake()->randomElement(Car::FUEL_TYPES),
            'transmission' => fake()->randomElement(Car::TRANSMISSION_TYPES),
            'notes' => fake()->optional(0.7)->sentence(),
        ];
    }
}
