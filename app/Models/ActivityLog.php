<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Modèle ActivityLog — journal d'activité pour tracer toutes les actions utilisateur. */
class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'properties',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    /** Utilisateur ayant effectué l'action. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Entité concernée par l'action (relation polymorphique). */
    public function subject()
    {
        return $this->morphTo(null, 'model_type', 'model_id');
    }

    /** Enregistre une nouvelle entrée dans le journal d'activité. */
    public static function log(string $action, string $description, ?Model $subject = null, ?array $properties = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $subject ? get_class($subject) : null,
            'model_id' => $subject?->id,
            'description' => $description,
            'properties' => $properties,
        ]);
    }
}
