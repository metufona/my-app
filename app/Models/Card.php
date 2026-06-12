<?php

namespace App\Models;

use App\Enums\CardType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['type','name','short_description','description','level','magicschool_id','casting_time','range','components','duration','damage','is_official'])]

class Card extends Model
{

    /** @use HasFactory<\Database\Factories\CardFactory> */
    use HasFactory;

    protected $casts = [
        'type' => CardType::class,
        'level' => 'integer',
        'magicschool_id' => 'integer',
        'is_official' => 'boolean',
    ];

    public function magicschools(): belongsTo
    {
        return $this->belongsTo(Magicschool::class);
    }
    public function characters(): BelongsToMany {
        return $this->belongsToMany(Character::class,
            'character_cards');
    }
}
