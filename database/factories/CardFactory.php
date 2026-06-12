<?php

namespace Database\Factories;

use App\Enums\CardType;
use App\Models\Card;
use App\Models\Magicschool;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Card>
 */
class CardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => CardType::Spell,
            'name' => fake()->sentence(2, true),
            'owner_user_id' => null,
            'source_card_id' => null,
            'short_description' => fake()->sentence(8, true),
            'description' => fake()->realTextBetween(minNbChars: 160, maxNbChars: 200, indexSize: 2),
            'level' => fake()->numberBetween(0, 9),
            'magicschool_id' => Magicschool::query()->inRandomOrder()->value('id'),
            'casting_time' => '1 action',
            'range' => '120 feet',
            'components' => fake()->randomElement(['V', 'S', 'M']),
            'duration' => 'Instantaneous',
            'damage' => '1d10 force',
            'is_official' => true,
        ];
    }
}
