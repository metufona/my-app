<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MagicschoolsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
$magicschools = [
    ['name'=>'Ограждение','name_en'=>'Abjuration','description'=>'Магия защиты и сдерживания. Создает барьеры, поглощает урон, развеивает другие заклинания и защищает от вреда',  'created_at' => $now, 'updated_at' => $now],
    ['name'=>'Вызов','name_en'=>'Conjuration','description'=>'Магия перемещения и призыва. Позволяет телепортироваться, призывать существ из других миров или создавать предметы из ничего',  'created_at' => $now, 'updated_at' => $now],
    ['name'=>'Прорицание','name_en'=>'Divination','description'=>'Магия получения информации. Фокусируется на поиске утерянных предметов, чтении мыслей, видении сквозь иллюзии и предсказании будущего',  'created_at' => $now, 'updated_at' => $now],
    ['name'=>'Очарование','name_en'=>'Enchantment','description'=>'Магия манипулирования разумом. Позволяет очаровывать, подчинять чужую волю, успокаивать врагов или вызывать у них замешательство',  'created_at' => $now, 'updated_at' => $now],
    ['name'=>'Воплощение ','name_en'=>'Evocation','description'=>'Магия манипулирования энергией. Идеальна для нанесения прямого урона или экстренного лечения. Включает стихийные взрывы и целительные потоки',  'created_at' => $now, 'updated_at' => $now],
    ['name'=>'Иллюзия  ','name_en'=>'Illusion','description'=>'Магия обмана чувств. Создает звуки, зрительные образы или меняет восприятие окружающих для сокрытия или дезориентации',  'created_at' => $now, 'updated_at' => $now],
    ['name'=>'Некромантия ','name_en'=>'Necromancy','description'=>'Магия жизненной энергии. Работает с силами жизни и смерти. Позволяет оживлять мертвых, вытягивать силы из врагов или исцелять раны',  'created_at' => $now, 'updated_at' => $now],
    ['name'=>'Преобразование  ','name_en'=>'Transmutation','description'=>'Магия изменения материи. Изменяет свойства объектов или существ — их размер, форму, стихийную принадлежность или физические характеристики',  'created_at' => $now, 'updated_at' => $now],
];

        DB::table('magicschools')->insert(
            $magicschools
        );
    }
}
