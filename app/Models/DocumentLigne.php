<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Modèle DocumentLigne — représente une ligne de détail d'un document commercial. */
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

    /** Document parent auquel appartient cette ligne. */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
