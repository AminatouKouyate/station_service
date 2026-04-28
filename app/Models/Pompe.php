<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pompe extends Model
{
    protected $fillable = [
        'nom',
        'citerne_id',
        'station_id',
    ];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function citerne()
    {
        return $this->belongsTo(Citerne::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }
}
