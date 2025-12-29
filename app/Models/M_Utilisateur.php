<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Utilisateur extends Model
{
     protected $table = 'utilisateurs';
    protected $primaryKey = 'id_util';
    protected $fillable = [
        'nom_util',
        'prenom_util',
        'tel_util',
        'email_util',
        'mdp_util',
        'statut_util',
        'num_cnib',
        'id_role',
        'points_total',
        'created_at',
        'updated_at',
    ];
    public $timestamps = true;



    public function role()
    {
        return $this->belongsTo(M_Role::class, 'id_role', 'id_role');
    }
}
