<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Modèle Approvisionnement — livraison vers une station et/ou remplissage d'une citerne. Workflow : en_attente → validé/rejeté. */
class Approvisionnement extends Model
{
    use HasFactory;
    /** Constantes des statuts possibles d'un approvisionnement. */
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_VALIDE = 'valide';
    const STATUT_REJETE = 'rejete';

    protected $fillable = [
        'station_id',
        'fournisseur_id',
        'citerne_id',
        'from_citerne',
        'produit_id',
        'quantite',
        'prix_unitaire',
        'prix_total',
        'date_approvisionnement',
        'est_import',
        'statut',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2',
        'date_approvisionnement' => 'date',
        'est_import' => 'boolean',
        'from_citerne' => 'boolean',
    ];

    /** Station destinataire de l'approvisionnement. */
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    /** Fournisseur de l'approvisionnement (optionnel). */
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /** Citerne associée (optionnel). */
    public function citerne()
    {
        return $this->belongsTo(Citerne::class);
    }

    /** Produit approvisionné. */
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    /** Dépenses associées à cet approvisionnement (voyage). */
    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    /** Vérifie si l'approvisionnement est en attente de validation. */
    public function isEnAttente(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }

    /** Vérifie si l'approvisionnement a été validé. */
    public function isValide(): bool
    {
        return $this->statut === self::STATUT_VALIDE;
    }

    /** Dernier prix d'approvisionnement validé d'un produit dans une station. */
    public static function dernierPrixStation(int $stationId, int $produitId, $date = null): ?float
    {
        $query = static::query()
            ->where('station_id', $stationId)
            ->where('produit_id', $produitId)
            ->where('statut', self::STATUT_VALIDE)
            ->whereNotNull('prix_unitaire');

        if ($date) {
            $query->whereDate('date_approvisionnement', '<=', $date);
        }

        $prix = $query
            ->orderByDesc('date_approvisionnement')
            ->orderByDesc('id')
            ->value('prix_unitaire');

        return $prix !== null ? (float) $prix : null;
    }

    /** Retourne les libellés lisibles des statuts. */
    public static function statutLabels(): array
    {
        return [
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_VALIDE => 'Validé',
            self::STATUT_REJETE => 'Rejeté',
        ];
    }

    /** Accesseur — retourne le libellé du statut actuel. */
    public function getStatutLabelAttribute(): string
    {
        return self::statutLabels()[$this->statut] ?? $this->statut;
    }
}
