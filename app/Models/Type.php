<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Type extends Model
{
    protected $fillable = ['name', 'color'];

    public function pokemon(): HasMany
    {
        return $this->hasMany(Pokemon::class, 'primary_type_id');
    }
}
