<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Facture extends Model
{
    protected $table = 'factures';
    protected $primaryKey = 'id_fact';
    public $incrementing = true;
    protected $fillable = ['id_comp','cpt','annee','num_fact'];
    public $timestamp=true;

    public function compagnie()
    {
        return $this->belongsTo(M_Compagnie::class, 'id_comp', 'id_comp');
    }
}
