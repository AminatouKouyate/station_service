<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Citerne extends Model
{
    protected $fillable = [
        'nom',
        'produit_id',
        'capacite',
        'stock_actuel',
        'station_id',
    ];

    protected $casts = [
        'capacite' => 'decimal:2',
        'stock_actuel' => 'decimal:2',
    ];

    public function getDisponibleAttribute()
    {
        return max(0, $this->capacite - $this->stock_actuel);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function pompes()
    {
        return $this->hasMany(Pompe::class);
    }

    public function approvisionnements()
    {
        return $this->hasMany(Approvisionnement::class);
    }
}
