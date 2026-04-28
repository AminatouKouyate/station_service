<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Produit extends Model
{
    protected $fillable = [
        'nom',
        'type',
        'prix_achat',
        'prix_vente',
        'stock',
        'unite',
    ];

    protected $casts = [
        'prix_achat' => 'decimal:2',
        'prix_vente' => 'decimal:2',
        'stock' => 'decimal:2',
    ];

    public function scopeActive($query)
    {
        if (Schema::hasColumn($query->getModel()->getTable(), 'is_active')) {
            return $query->where('is_active', true);
        }

        return $query;
    }

    public function citernes()
    {
        return $this->hasMany(Citerne::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }
}
