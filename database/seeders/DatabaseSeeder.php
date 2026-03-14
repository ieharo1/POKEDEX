<?php

namespace Database\Seeders;

use App\Models\Ability;
use App\Models\Pokemon;
use App\Models\Type;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@pokedex.com',
        ]);

        $types = Type::factory(18)->create();
        $abilities = Ability::factory(15)->create();

        $pokemon = Pokemon::factory(20)->create();

        foreach ($pokemon as $p) {
            $p->abilities()->attach(
                $abilities->random(rand(1, 3))->pluck('id')->toArray()
            );
        }
    }
}
