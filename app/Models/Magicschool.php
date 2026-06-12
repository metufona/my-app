<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name','name_en','description','is_official'])]
class Magicschool extends Model
{
    public function cards(): HasMany {
        return $this->hasMany(Card::class);
    }
}
