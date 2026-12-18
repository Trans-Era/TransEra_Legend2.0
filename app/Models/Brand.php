<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory;

    /**
     * @return HasMany<Car>
     */
    public function car(): HasMany
    {
        return $this->hasMany(Car::class);
    }

    /**
     * Identifiant lisible pour les URL de filtre (ex. "muscle-car").
     */
    protected function slug(): Attribute
    {
        return Attribute::get(fn () => Str::slug($this->name));
    }
}
