<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Modèle Pompe — représente une pompe à carburant rattachée à une station. */
class Pompe extends Model
{
    protected $fillable = [
        'nom',
        'station_id',
        'citerne_id',
    ];

    /** Station à laquelle appartient cette pompe. */
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    /** Ventes effectuées via cette pompe. */
    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    /** Citerne alimentant cette pompe. */
    public function citerne()
    {
        return $this->belongsTo(Citerne::class);
    }
}
