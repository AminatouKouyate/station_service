<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function citernes()
    {
        return $this->hasMany(Citerne::class);
    }

    public function pompes()
    {
        return $this->hasMany(Pompe::class);
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
