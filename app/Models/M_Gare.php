<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Gare extends Model
{
     protected $table = 'gares';
    protected $primaKey = 'id_gare';
    protected $fillable = [
        'nom_depart', 
        'lieu_gare_dep',
        'nom_arrive',
        'lieu_gare_arriv',
        'id_comp',  // Assure-toi que le champ 'id_comp' est dans $fillable
    ];
    public $timestamp=true;

    /**
     * Get the compagnie that owns the M_Gare
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function compagnie()
    {
        return $this->belongsTo(M_Compagnie::class, 'id_comp', 'id_comp');
    }
}
