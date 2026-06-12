<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\Character;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;


/**
 * @extends Factory<Character>
 */
class CharacterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cards_ids = Card::query()
            ->inRandomOrder()
            ->limit(3)
            ->pluck('id')
            ->toArray();
        return [
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'name' => fake()->name(),
            'class' => fake()->word(),
            'subclass' => fake()->word(),
            'level' => fake()->numberBetween(1,20),
        ];
    }
}
