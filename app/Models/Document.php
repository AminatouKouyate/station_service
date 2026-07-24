<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Modèle Document — représente un document commercial (facture, bon de commande, bon de livraison, bon de réception). */
class Document extends Model
{
    /** Constantes des types de documents disponibles. */
    public const TYPE_PROFORMA = 'proforma';
    public const TYPE_FACTURE = 'facture';
    public const TYPE_BON_COMMANDE = 'bon_commande';
    public const TYPE_BON_LIVRAISON = 'bon_livraison';
    public const TYPE_BON_RECEPTION = 'bon_reception';


    protected $fillable = [
        'type',
        'numero',
        'client_id',
        'fournisseur_id',
        'user_id',
        'vente_id',
        'date_document',
        'montant_total',
        'montant_paye',
        'notes',
    ];

    protected $casts = [
        'date_document' => 'date',
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
    ];

    /** Retourne la liste des types de documents. */
    public static function types(): array
    {
        return [
            self::TYPE_PROFORMA,
            self::TYPE_FACTURE,
            self::TYPE_BON_COMMANDE,
            self::TYPE_BON_LIVRAISON,
            self::TYPE_BON_RECEPTION,
        ];
    }

    /** Retourne les libellés lisibles des types de documents. */
    public static function typeLabels(): array
    {
        return [
            self::TYPE_PROFORMA => 'Facture proforma',
            self::TYPE_FACTURE => 'Facture',
            self::TYPE_BON_COMMANDE => 'Bon de commande',
            self::TYPE_BON_LIVRAISON => 'Bon de livraison',
            self::TYPE_BON_RECEPTION => 'Bon de réception',

        ];
    }

    /** Accesseur — retourne le libellé du type de document. */
    public function getTypeLabelAttribute(): string
    {
        return self::typeLabels()[$this->type] ?? ucfirst($this->type);
    }

    /** Génère un numéro unique pour un document (ex: FAC-2026-0001). */
    public static function generateNumero(string $type): string
    {
        $prefixes = [
            self::TYPE_PROFORMA => 'PRO',
            self::TYPE_FACTURE => 'FAC',
            self::TYPE_BON_COMMANDE => 'BC',
            self::TYPE_BON_LIVRAISON => 'BL',
            self::TYPE_BON_RECEPTION => 'BR',

        ];
        $prefix = $prefixes[$type] ?? 'DOC';
        $year = now()->format('Y');
        $last = self::where('type', $type)->whereYear('created_at', $year)->count() + 1;

        return sprintf('%s-%s-%04d', $prefix, $year, $last);
    }

    /** Lignes (détails) du document. */
    public function lignes()
    {
        return $this->hasMany(DocumentLigne::class);
    }

    /** Client associé au document (pour factures, bons de livraison). */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /** Fournisseur associé (pour bons de réception). */
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /** Utilisateur ayant créé le document. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Vente associée au document (optionnel). */
    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }
}
