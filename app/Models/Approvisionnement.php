<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approvisionnement extends Model
{
    protected $fillable = [
        'fournisseur_id',
        'citerne_id',
        'quantite',
        'prix_total',
        'date_approvisionnement',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_total' => 'decimal:2',
        'date_approvisionnement' => 'date',
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function citerne()
    {
        return $this->belongsTo(Citerne::class);
    }
}
