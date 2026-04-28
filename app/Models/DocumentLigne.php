<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentLigne extends Model
{
    protected $fillable = [
        'document_id',
        'designation',
        'quantite',
        'prix_unitaire',
        'montant',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'montant' => 'decimal:2',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
