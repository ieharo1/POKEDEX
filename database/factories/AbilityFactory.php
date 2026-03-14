<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ability>
 */
class AbilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $abilities = [
            ['name' => 'Overgrow', 'description' => 'Powers up Grass-type moves when HP is low.'],
            ['name' => 'Blaze', 'description' => 'Powers up Fire-type moves when HP is low.'],
            ['name' => 'Torrent', 'description' => 'Powers up Water-type moves when HP is low.'],
            ['name' => 'Static', 'description' => 'May paralyze attackers on contact.'],
            ['name' => 'Lightning Rod', 'description' => 'Draws electric moves to boost Special Attack.'],
            ['name' => 'Pressure', 'description' => 'Opposing Pokemon receive more damage from moves.'],
            ['name' => 'Intimidate', 'description' => 'Lowers opponent\'s Attack on entering battle.'],
            ['name' => 'Guts', 'description' => 'Boosts Attack when statused.'],
            ['name' => 'Speed Boost', 'description' => 'Boosts Speed each turn.'],
            ['name' => 'Keen Eye', 'description' => 'Prevents accuracy loss.'],
            ['name' => 'Inner Focus', 'description' => 'Prevents flinching.'],
            ['name' => 'Levitate', 'description' => 'Evades Ground-type moves.'],
            ['name' => 'Trace', 'description' => 'Copies opponent\'s Ability on entry.'],
            ['name' => 'Compound Eyes', 'description' => 'Boosts accuracy.'],
            ['name' => 'Tinted Lens', 'description' => 'Powers up not-very-effective moves.'],
        ];
        $ability = fake()->randomElement($abilities);
        return [
            'name' => $ability['name'],
            'description' => $ability['description'],
            'is_hidden' => fake()->boolean(20),
        ];
    }
}
