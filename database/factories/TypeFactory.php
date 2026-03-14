<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Type>
 */
class TypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = [
            ['name' => 'Normal', 'color' => '#A8A878'],
            ['name' => 'Fire', 'color' => '#F08030'],
            ['name' => 'Water', 'color' => '#6890F0'],
            ['name' => 'Electric', 'color' => '#F8D030'],
            ['name' => 'Grass', 'color' => '#78C850'],
            ['name' => 'Ice', 'color' => '#98D8D8'],
            ['name' => 'Fighting', 'color' => '#C03028'],
            ['name' => 'Poison', 'color' => '#A040A0'],
            ['name' => 'Ground', 'color' => '#E0C068'],
            ['name' => 'Flying', 'color' => '#A890F0'],
            ['name' => 'Psychic', 'color' => '#F85888'],
            ['name' => 'Bug', 'color' => '#A8B820'],
            ['name' => 'Rock', 'color' => '#B8A038'],
            ['name' => 'Ghost', 'color' => '#705898'],
            ['name' => 'Dragon', 'color' => '#7038F8'],
            ['name' => 'Dark', 'color' => '#705848'],
            ['name' => 'Steel', 'color' => '#B8B8D0'],
            ['name' => 'Fairy', 'color' => '#EE99AC'],
        ];
        $type = fake()->randomElement($types);
        return [
            'name' => $type['name'],
            'color' => $type['color'],
        ];
    }
}
