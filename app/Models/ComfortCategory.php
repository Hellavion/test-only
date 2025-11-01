<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComfortCategory extends Model
{
    protected $fillable = ['name', 'level'];

    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class);
    }

    public function carModels(): HasMany
    {
        return $this->hasMany(CarModel::class);
    }
}
