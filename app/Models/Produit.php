<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/** Modèle Produit — représente un produit vendu (ex: essence, gasoil, lubrifiant). */
class Produit extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'type',
        'prix_vente',
        'stock',
        'unite',
    ];

    protected $casts = [
        'prix_vente' => 'decimal:2',
        'stock' => 'decimal:2',
    ];

    /** Scope — filtre les produits actifs (si la colonne is_active existe). */
    public function scopeActive($query)
    {
        if (Schema::hasColumn($query->getModel()->getTable(), 'is_active')) {
            return $query->where('is_active', true);
        }

        return $query;
    }

    /** Citernes contenant ce produit. */
    public function citernes()
    {
        return $this->hasMany(Citerne::class);
    }

    /** Ventes de ce produit. */
    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }
}
