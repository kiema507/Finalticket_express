<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Trajet extends Model
{
    protected $table='trajets';
    protected $primaryKey='id_trajet';
    protected $fillable=['depart_trajet','arrive_trajet','distance','id_util'];
    public $timestamp=true;


    public function localites()
    {
        return $this->hasMany(M_Localite::class, 'id_trajet', 'id_trajet')->orderBy('ordre_loc');
    }
}
