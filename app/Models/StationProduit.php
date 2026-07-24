<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Modèle StationProduit — table pivot gérant le stock d'un produit dans une station. */
class StationProduit extends Model
{
    use HasFactory;
    protected $table = 'station_produit';

    protected $fillable = [
        'station_id',
        'produit_id',
        'stock',
    ];

    protected $casts = [
        'stock' => 'decimal:2',
    ];

    /** Station concernée. */
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    /** Produit concerné. */
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
