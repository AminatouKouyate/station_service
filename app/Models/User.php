<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    const ROLE_ADMIN = 'admin';
    const ROLE_GERANT = 'gerant';
    const ROLE_CAISSIER = 'caissier';
    const ROLE_POMPISTE = 'pompiste';

    const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_GERANT,
        self::ROLE_CAISSIER,
        self::ROLE_POMPISTE,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'station_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isGerant(): bool
    {
        return $this->role === self::ROLE_GERANT;
    }

    public function isCaissier(): bool
    {
        return $this->role === self::ROLE_CAISSIER;
    }

    public function isPompiste(): bool
    {
        return $this->role === self::ROLE_POMPISTE;
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }
}
