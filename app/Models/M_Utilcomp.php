<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Utilcomp extends Model
{
    protected $table ="util_comp";
    protected $primaryKey="id_uc";
    protected $fillable =["nom_uc","prenom_uc","email_uc","tel_uc","mdp_uc","statut_uc","id_comp","lieux","created_at","updated_at"];
    public $timestamp=true;


    public function compagnie()
    {
        return $this->belongsTo(M_Compagnie::class, 'id_comp', 'id_comp');
        
    }
}
