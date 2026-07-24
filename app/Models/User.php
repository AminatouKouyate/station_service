<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** Modèle Utilisateur — gère l'authentification et les rôles (admin, gérant, comptable, pompiste). */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Constantes des rôles disponibles dans l'application. */
    const ROLE_ADMIN = 'admin';
    const ROLE_GERANT = 'gerant';
    const ROLE_POMPISTE = 'pompiste';
    const ROLE_COMPTABLE = 'comptable';

    const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_GERANT,
        self::ROLE_POMPISTE,
        self::ROLE_COMPTABLE,
    ];

    /** Champs autorisés pour l'assignation en masse. */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'station_id',
    ];

    /** Champs masqués dans les réponses JSON. */
    protected $hidden = [
        'password',
    ];

    /** Conversion automatique des types de colonnes. */
    protected $casts = [
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    /** Vérifie si l'utilisateur est admin. */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** Vérifie si l'utilisateur est gérant. */
    public function isGerant(): bool
    {
        return $this->role === self::ROLE_GERANT;
    }

    /** Vérifie si l'utilisateur est pompiste. */
    public function isPompiste(): bool
    {
        return $this->role === self::ROLE_POMPISTE;
    }

    /** Vérifie si l'utilisateur est comptable. */
    public function isComptable(): bool
    {
        return $this->role === self::ROLE_COMPTABLE;
    }

    /** Station assignée à l'utilisateur (optionnel). */
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    /** Ventes effectuées par cet utilisateur. */
    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    /** Description affichée dans le menu utilisateur AdminLTE. */
    public function adminlte_desc(): string
    {
        return ucfirst($this->role) . ($this->station ? ' — ' . $this->station->nom : '');
    }
}
