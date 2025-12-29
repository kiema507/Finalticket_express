<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Bus extends Model
{
    protected $table='bus';
    protected $primaryKey='id_bus';
    protected $fillable=['numero_bus','capacite','marque','id_comp','limite','id_util'];
    
    public function compagnie()
    {
        return $this->belongsTo(M_Compagnie::class, 'id_comp','id_comp');
    }

    public function horaires()
    {
        return $this->hasMany(M_Horaire::class, 'id_bus','id_bus');
    }
}
