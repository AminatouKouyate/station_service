<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Depense extends Model
{
    protected $fillable = [
        'description',
        'montant',
        'date_depense',
        'station_id',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_depense' => 'date',
    ];

    protected static array $categories = [
        'salaires' => 'Salaires',
        'entretien' => 'Entretien',
        'fournitures' => 'Fournitures',
        'transport' => 'Transport',
        'divers' => 'Divers',
    ];

    public static function categories(): array
    {
        return array_keys(static::$categories);
    }

    public static function categoryLabels(): array
    {
        return static::$categories;
    }

    public function getCategoryLabelAttribute(): string
    {
        return static::$categories[$this->category] ?? $this->category;
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}