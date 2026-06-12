<?php

namespace App\Enums;

enum CardType: string
{
    case Skill = 'skill';
    case Spell = 'spell';


    public function label(): string
    {
        return match ($this) {
            self::Skill => 'Навык',
            self::Spell => 'Заклинание',
        };
    }
}
