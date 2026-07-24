<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Modèle Vente — représente une vente de carburant (station ou citerne/grossiste). */
class Vente extends Model
{
    use HasFactory;
    /** Champs autorisés pour l'assignation en masse. */
    protected $fillable = [
        'station_id',
        'pompe_id',
        'citerne_id',
        'produit_id',
        'user_id',
        'client_id',
        'type_vente',
        'quantite',
        'prix_unitaire',
        'prix_total',
        'date_vente',
        'date_depart',
        'date_arrivee',
        'cout_achat',
        'benefice',
    ];

    /** Conversion automatique des types de colonnes. */
    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2',
        'cout_achat' => 'decimal:2',
        'benefice' => 'decimal:2',
        'date_vente' => 'date',
        'date_depart' => 'date',
        'date_arrivee' => 'date',
    ];

    /** Station où la vente a été effectuée. */
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    /** Pompe utilisée (ventes par pompe uniquement). */
    public function pompe()
    {
        return $this->belongsTo(Pompe::class);
    }

    /** Produit vendu. */
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    /** Utilisateur (pompiste/gérant) ayant effectué la vente. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Client associé à la vente (optionnel). */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /** Citerne utilisée (ventes grossistes uniquement). */
    public function citerne()
    {
        return $this->belongsTo(Citerne::class);
    }

    /** Documents (factures) associés à cette vente. */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /** Dépenses associées à cette vente (voyage citerne). */
    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    /** Vérifie si c'est une vente grossiste (via citerne). */
    public function isVenteCiterne(): bool
    {
        return $this->type_vente === 'citerne';
    }

    /** Vérifie si la citerne est encore en voyage (pas encore revenue). */
    public function estEnVoyage(): bool
    {
        return $this->date_arrivee === null;
    }

    /**
     * Toutes les dépenses prises en compte pour le bénéfice net du voyage.
     *
     * Inclut les dépenses directement liées à ce voyage (vente_id) ainsi que
     * toutes les dépenses de la citerne sur l'intervalle [date_depart, date_arrivee]
     * (la date d'arrivée vaut « aujourd'hui » tant que la citerne n'est pas revenue).
     */
    public function depensesVoyage()
    {
        $debut = $this->date_depart ?? $this->date_vente;
        $fin = $this->date_arrivee ?? now();

        return Depense::query()->where(function ($q) use ($debut, $fin) {
            $q->where('vente_id', $this->id);

            if ($this->citerne_id) {
                $q->orWhere(function ($q2) use ($debut, $fin) {
                    $q2->where('citerne_id', $this->citerne_id);
                    if ($debut) {
                        $q2->whereBetween('date_depense', [$debut, $fin]);
                    }
                });
            }
        });
    }

    /** Calcule et retourne le bénéfice (prix_total - cout_achat). */
    public function getBeneficeAttribute(): float
    {
        if ($this->attributes['benefice'] !== null) {
            return (float) $this->attributes['benefice'];
        }

        $coutAchat = (float) ($this->attributes['cout_achat'] ?? 0);
        $prixTotal = (float) ($this->attributes['prix_total'] ?? 0);

        return max(0, $prixTotal - $coutAchat);
    }

    /** Scope pour les ventes de citerne. */
    public function scopeVenteCiterne($query)
    {
        return $query->where('type_vente', 'citerne');
    }

    /** Scope pour les ventes de station (pompe). */
    public function scopeVentePompe($query)
    {
        return $query->where('type_vente', 'pompe');
    }
}
