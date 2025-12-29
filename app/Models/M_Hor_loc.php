<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Hor_loc extends Model
{
      protected $table = 'horloc';
       protected $primaryKey = 'id_hor_loc'; // <-- corrige ici;
        protected $fillable = [
            'id_loc', 
            'id_hor',
            'prix_aller',
            'prix_aller_retour',
            'distance' 
        ];
        public $timestamps = false; // <=== ajoute ceci
        public function localite() {
            return $this->belongsTo(M_Localite::class, 'id_loc', 'id_loc');
        }

         public function horaire()
    {
        return $this->belongsTo(M_Horaire::class, 'id_hor','id_hor');
    }
}
