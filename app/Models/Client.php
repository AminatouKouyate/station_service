<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Modèle Client — représente un client (détaillant ou grossiste). */
class Client extends Model
{
    protected $fillable = [
        'nom',
        'telephone',
        'adresse',
        'email',
        'type',
    ];

    /** Vérifie si le client est de type grossiste. */
    public function isGrossiste(): bool
    {
        return $this->type === 'grossiste';
    }

    /** Ventes associées à ce client. */
    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }
}
