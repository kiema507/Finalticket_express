<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Compagnie extends Model
{
    protected $table = 'compagnies';
    protected $primaryKey = 'id_comp';
    protected $fillable=['nom_comp','adresse_comp','tele_com','id_util','logo_comp','created_at','updated_at'];
    public $timestamp=true;

    /**
     * Get all of the gares for the M_Compagnie
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function gares()
    {
        return $this->hasMany(M_Gare::class, 'id_comp', 'id_comp');
    }

    public function bus()
    {
        return $this->hasMany(M_Bus::class, 'id_comp','id_comp');
    }
}
