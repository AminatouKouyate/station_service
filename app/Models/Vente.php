<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    protected $fillable = [
        'pompe_id',
        'produit_id',
        'user_id',
        'client_id',
        'quantite',
        'prix_unitaire',
        'prix_total',
        'date_vente',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2',
        'date_vente' => 'date',
    ];

    public function pompe()
    {
        return $this->belongsTo(Pompe::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
