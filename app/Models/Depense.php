<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Modèle Dépense — représente une charge financière (réparation, taxe, salaires, etc.). */
class Depense extends Model
{
    /** Constantes des sources d'argent pour les dépenses. */
    const SOURCE_STATION = 'station';
    const SOURCE_ADMIN_PDG = 'admin_pdg';

    protected $fillable = [
        'category',
        'description',
        'montant',
        'date_depense',
        'station_id',
        'citerne_id',
        'vente_id',
        'approvisionnement_id',
        'source_argent',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_depense' => 'date',
    ];

    /** Liste des catégories de dépenses avec leurs libellés. */
    protected static array $categories = [
        'reparation' => 'Réparation',
        'taxe' => 'Taxe',
        'salaires' => 'Salaires',
        'entretien' => 'Entretien',
        'fournitures' => 'Fournitures',
        'transport' => 'Transport',
        'carburant_transport' => 'Carburant transport',
        'peage' => 'Péage',
        'hebergement' => 'Hébergement',
        'frais_deplacement' => 'Frais de déplacement',
        'autres_charges' => 'Autres charges',
    ];

    public static function categories(): array
    {
        return array_keys(static::$categories);
    }

    public static function categoryLabels(): array
    {
        return static::$categories;
    }

    /** Retourne les libellés lisibles des sources d'argent. */
    public static function sourceLabels(): array
    {
        return [
            self::SOURCE_STATION => 'Station',
            self::SOURCE_ADMIN_PDG => 'Admin / PDG',
        ];
    }

    /** Accesseur — retourne le libellé de la source d'argent. */
    public function getSourceLabelAttribute(): string
    {
        return self::sourceLabels()[$this->source_argent] ?? $this->source_argent ?? 'Station';
    }

    /** Vérifie si la dépense provient de la caisse station. */
    public function isSourceStation(): bool
    {
        return $this->source_argent === self::SOURCE_STATION;
    }

    /** Accesseur — retourne le libellé de la catégorie. */
    public function getCategoryLabelAttribute(): string
    {
        return static::$categories[$this->category] ?? $this->category ?? 'Non classé';
    }

    /** Produit concerné par la dépense (optionnel). */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    /** Station où la dépense a été enregistrée. */
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    /** Citerne concernée par la dépense (optionnel). */
    public function citerne(): BelongsTo
    {
        return $this->belongsTo(Citerne::class);
    }

    /** Vente (voyage citerne) concernée par la dépense (optionnel). */
    public function vente(): BelongsTo
    {
        return $this->belongsTo(Vente::class);
    }

    /** Approvisionnement (voyage) associé à la dépense (optionnel). */
    public function approvisionnement(): BelongsTo
    {
        return $this->belongsTo(Approvisionnement::class);
    }

    /** Utilisateur ayant enregistré la dépense. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
