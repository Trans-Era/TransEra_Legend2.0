<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Car extends Model
{
    use HasFactory;

    protected $casts = [
        'year' => 'integer',
    ];

    /**
     * Retourne le prix pour une semaine
     */
    public function getWeekPrice() : int
    {
        return $this->price * 7 * 0.80;
    }

    /**
     * Retourne le prix pour un jour d'un weekend
     */
    public function getWeekEndDayPrice() : int
    {
        return $this->price * 1.3;
    }

    public function getWeekEndPrice() : int
    {
        return $this->price * 3 *  1.05;
    }

    public function get3dayPrice() : int
    {
        return $this->price * 3 *  0.80;
    }

    /**
     * Image des cartes (accueil, /cars) : version "-card" recadrée par
     * tools/car_card_thumbnail.py si elle existe, sinon la miniature d'origine.
     */
    protected function cardThumbnail(): Attribute
    {
        return Attribute::get(function () {
            $card = Str::replaceLast('.webp', '-card.webp', (string) $this->thumbnail);

            return $card !== $this->thumbnail && is_file(public_path($card)) ? $card : $this->thumbnail;
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<Brand, Car>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return BelongsTo<Modele, Car>
     */
    public function modele(): BelongsTo
    {
        return $this->belongsTo(Modele::class);
    }

    /**
     * @return BelongsTo<Type, Car>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    /**
     * Note: "description" et "photo" sont aussi des colonnes de la table cars,
     * d'où les noms au pluriel pour les relations.
     *
     * @return HasMany<Description>
     */
    public function descriptions(): HasMany
    {
        return $this->hasMany(Description::class);
    }

    /**
     * Valeur d'une description (info1, info2...) à partir de la relation chargée.
     */
    public function getDescriptionValue(string $name): string
    {
        return (string) optional($this->descriptions->firstWhere('name', $name))->value;
    }

    /**
     * @return HasMany<Photo>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
