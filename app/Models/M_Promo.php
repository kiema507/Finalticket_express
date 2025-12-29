<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Promo extends Model
{
    protected $table='promotions';
    protected $primaryKey='id_prom';
    protected $fillable=['titre','description','type_remise','remise','date_debut','date_fin','id_comp','created_at','updated_at'];
    public $timestamps = true; // ✅

    public function compagnie()
    {
        return $this->belongsTo(M_Compagnie::class, 'id_comp', 'id_comp');
    }

    public function bus() {
        return $this->hasManyThrough(M_Bus::class, M_Compagnie::class, 'id_comp', 'id_comp', 'id_comp', 'id_comp');
    }

    
}