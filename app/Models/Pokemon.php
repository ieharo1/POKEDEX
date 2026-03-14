<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pokemon extends Model
{
    protected $fillable = [
        'name',
        'pokedex_number',
        'description',
        'image_url',
        'primary_type_id',
        'secondary_type_id',
        'hp',
        'attack',
        'defense',
        'speed',
    ];

    public function primaryType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'primary_type_id');
    }

    public function secondaryType(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'secondary_type_id');
    }

    public function abilities(): BelongsToMany
    {
        return $this->belongsToMany(Ability::class, 'pokemon_ability');
    }
}
