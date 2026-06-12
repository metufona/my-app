<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Card;
use App\Models\Character;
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
         User::factory(5)->create();

//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);

        $this->call([
            MagicschoolsSeeder::class,
            CardSeeder::class,
        ]);

        $cards = Card::factory(15)->create();
        $characters = Character::factory(5)->count(10)
            ->hasAttached(
                Card::factory()->count(3)
            )
            ->create();
    }
}

