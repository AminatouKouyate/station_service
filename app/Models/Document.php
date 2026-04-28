<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    public const TYPE_FACTURE = 'facture';
    public const TYPE_BON_COMMANDE = 'bon_commande';
    public const TYPE_BON_LIVRAISON = 'bon_livraison';
    public const TYPE_BON_RECEPTION = 'bon_reception';
    public const TYPE_PROFORMA = 'proforma';

    protected $fillable = [
        'type',
        'numero',
        'client_id',
        'fournisseur_id',
        'user_id',
        'date_document',
        'montant_total',
        'notes',
    ];

    protected $casts = [
        'date_document' => 'date',
        'montant_total' => 'decimal:2',
    ];

    public static function types(): array
    {
        return [
            self::TYPE_FACTURE,
            self::TYPE_BON_COMMANDE,
            self::TYPE_BON_LIVRAISON,
            self::TYPE_BON_RECEPTION,
            self::TYPE_PROFORMA,
        ];
    }

    public static function typeLabels(): array
    {
        return [
            self::TYPE_FACTURE => 'Facture',
            self::TYPE_BON_COMMANDE => 'Bon de commande',
            self::TYPE_BON_LIVRAISON => 'Bon de livraison',
            self::TYPE_BON_RECEPTION => 'Bon de réception',
            self::TYPE_PROFORMA => 'Facture pro forma',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return self::typeLabels()[$this->type] ?? ucfirst($this->type);
    }

    public static function generateNumero(string $type): string
    {
        $prefixes = [
            self::TYPE_FACTURE => 'FAC',
            self::TYPE_BON_COMMANDE => 'BC',
            self::TYPE_BON_LIVRAISON => 'BL',
            self::TYPE_BON_RECEPTION => 'BR',
            self::TYPE_PROFORMA => 'PF',
        ];
        $prefix = $prefixes[$type] ?? 'DOC';
        $year = now()->format('Y');
        $last = self::where('type', $type)->whereYear('created_at', $year)->count() + 1;

        return sprintf('%s-%s-%04d', $prefix, $year, $last);
    }

    public function lignes()
    {
        return $this->hasMany(DocumentLigne::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
