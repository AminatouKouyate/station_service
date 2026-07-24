<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Modèle Citerne — représente un réservoir de stockage de carburant (mobile ou fixe). */
class Citerne extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'produit_id',
        'capacite_max',
        'stock_actuel',
        'plaque_avant',
        'plaque_arriere',
        'prix_achat_unitaire',
    ];

    protected $casts = [
        'capacite_max' => 'decimal:2',
        'stock_actuel' => 'decimal:2',
        'prix_achat_unitaire' => 'decimal:2',
    ];

    /** Accesseur — calcule la capacité restante disponible (capacité max - stock actuel). */
    public function getDisponibleAttribute()
    {
        return max(0, $this->capacite_max - $this->stock_actuel);
    }

    /** Vérifie si la citerne est vide (stock à zéro). */
    public function isEmpty(): bool
    {
        return $this->stock_actuel <= 0;
    }

    /** Vérifie si la citerne peut recevoir un produit donné. */
    public function canReceiveProduit(int $produitId): bool
    {
        return $this->isEmpty() || $this->produit_id === $produitId;
    }

    /** Accesseur — retourne le libellé du produit actuel ou "Vide". */
    public function getProduitActuelLabelAttribute(): string
    {
        if ($this->isEmpty() || !$this->produit_id) {
            return 'Vide';
        }

        return $this->produit->nom ?? '—';
    }

    /** Nom + plaques pour affichage (listes, approvisionnements). */
    public function getLibelleAttribute(): string
    {
        $nom = $this->nom ?: 'Citerne #'.$this->id;
        $avant = trim((string) ($this->plaque_avant ?? ''));
        $arriere = trim((string) ($this->plaque_arriere ?? ''));

        if ($avant === '' && $arriere === '') {
            return $nom;
        }

        $plaques = $avant;
        if ($arriere !== '') {
            $plaques .= ($plaques !== '' ? ' / ' : '').$arriere;
        }

        return "{$nom} — {$plaques}";
    }

    /** Produit stocké dans cette citerne. */
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    /** Approvisionnements ayant alimenté cette citerne. */
    public function approvisionnements()
    {
        return $this->hasMany(Approvisionnement::class);
    }

    /** Citernes avec stock disponible et un produit chargé. */
    public function scopeDisponible($query)
    {
        return $query->where('stock_actuel', '>', 0)->whereNotNull('produit_id');
    }

    /** Dernier prix unitaire d'approvisionnement validé pour le produit actuel. */
    public function dernierPrixApprovision(): ?float
    {
        if (!$this->produit_id) {
            return null;
        }

        $prix = $this->approvisionnements()
            ->where('produit_id', $this->produit_id)
            ->where('statut', 'valide')
            ->whereNotNull('prix_unitaire')
            ->latest('date_approvisionnement')
            ->value('prix_unitaire');

        return $prix !== null ? (float) $prix : null;
    }

    /** Pompes alimentées par cette citerne. */
    public function pompes()
    {
        return $this->hasMany(Pompe::class);
    }

    /**
     * Les ventes associées à cette citerne.
     */
    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    /**
     * Les dépenses associées à cette citerne.
     */
    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }
}
