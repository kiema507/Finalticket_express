<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Historique extends Model
{
    protected $table ='historiques';
    protected $primaryKey="id_histo";
    protected $fillable =["id_util","action","operation","created_at","updated_at"];
    public $timestamp=true;

    // Dans Historique.php
    public function utilisateur()
    {
        return $this->belongsTo(M_Utilisateur::class, 'id_util');
    }
}
