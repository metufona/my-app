<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CardSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('cards')->updateOrInsert(
            [
                'type' => 'spell',
                'name' => 'Мистический заряд [Eldritch Blast]',
                'owner_user_id' => null,
            ],
            [
                'source_card_id' => null,
                'short_description' => 'Дальнобойный луч силы, наносящий урон силовым уроном.',
                'description' => 'Вы выпускаете луч потрескивающей энергии в существо в пределах дистанции. На более высоких уровнях вы создаете дополнительные лучи.',
                'metadata' => json_encode([
                    'level' => 0,
                    'school' => 'evocation',
                    'casting_time' => '1 action',
                    'range' => '120 feet',
                    'components' => ['V', 'S'],
                    'duration' => 'Instantaneous',
                    'damage' => '1d10 force',
                ], JSON_UNESCAPED_UNICODE),
                'is_official' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
