<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Modèle Fournisseur — représente un fournisseur de carburant. */
class Fournisseur extends Model
{
    protected $fillable = [
        'nom',
        'telephone',
        'email',
    ];

    /** Approvisionnements fournis par ce fournisseur. */
    public function approvisionnements()
    {
        return $this->hasMany(Approvisionnement::class);
    }
}
