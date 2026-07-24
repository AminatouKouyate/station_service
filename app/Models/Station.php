<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Modèle Station — représente une station-service physique. */
class Station extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Pompes rattachées à cette station. */
    public function pompes()
    {
        return $this->hasMany(Pompe::class);
    }

    /** Ventes réalisées dans cette station. */
    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    /** Approvisionnements reçus par cette station. */
    public function approvisionnements()
    {
        return $this->hasMany(Approvisionnement::class);
    }

    /** Dépenses enregistrées pour cette station. */
    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    /** Personnel affecté à cette station. */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /** Produits disponibles dans cette station (table pivot). */
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'station_produit')
            ->withPivot('stock')
            ->withTimestamps();
    }

    /** Stock par produit dans cette station. */
    public function stockProduits()
    {
        return $this->hasMany(StationProduit::class);
    }

}
