<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Horaire extends Model
{
    protected $table='horaires';
    protected $primaryKey='id_hor';
    protected $fillable =['id_bus','id_trajet','id_util', 'heure'];
    public $timestamp=false;


    public function bus()
    {
        return $this->belongsTo(M_Bus::class, 'id_bus','id_bus');
    }

    public function trajet()
    {
        return $this->belongsTo(M_Trajet::class, 'id_trajet','id_trajet');
    }

    public function localites()
    {
        return $this->belongsToMany(M_Localite::class, 'horloc', 'id_hor', 'id_loc')
                    ->withPivot('prix_aller', 'prix_aller_retour', 'distance');
    }

     public function horlocs() {
        return $this->hasMany(M_Hor_loc::class, 'id_hor', 'id_hor');
    }
}
