<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Localite extends Model
{
        protected $table='localites';
        protected $primaryKey='id_loc';
        protected $fillable=['id_trajet','nom_loc','ordre_loc','created_at','updated_at'];
        public $timestamps = true; // pluriel "timestamps"

        /**
         * Get the trajet that owns the M_Localite
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
         */
        public function trajet()
        {
            return $this->belongsTo(M_Trajet::class, 'id_trajet', 'id_trajet');
        }


        public function trajets()
        {
            return $this->belongsToMany(M_Trajet::class, 'horloc', 'id_hor', 'id_loc')
                        ->withPivot('prix_aller', 'prix_aller_retour', 'distance');
        }
}
