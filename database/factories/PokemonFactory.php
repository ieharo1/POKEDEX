<?php

namespace Database\Factories;

use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pokemon>
 */
class PokemonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $pokemonNames = [
            'Bulbasaur', 'Ivysaur', 'Venusaur', 'Charmander', 'Charmeleon',
            'Charizard', 'Squirtle', 'Wartortle', 'Blastoise', 'Caterpie',
            'Metapod', 'Butterfree', 'Weedle', 'Kakuna', 'Beedrill',
            'Pidgey', 'Pidgeotto', 'Pidgeot', 'Rattata', 'Raticate',
        ];
        return [
            'name' => fake()->randomElement($pokemonNames),
            'pokedex_number' => fake()->unique()->numberBetween(1, 151),
            'description' => fake()->paragraph(),
            'image_url' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/' . fake()->numberBetween(1, 151) . '.png',
            'primary_type_id' => Type::factory(),
            'secondary_type_id' => Type::factory(),
            'hp' => fake()->numberBetween(30, 150),
            'attack' => fake()->numberBetween(30, 150),
            'defense' => fake()->numberBetween(30, 150),
            'speed' => fake()->numberBetween(30, 150),
        ];
    }
}
