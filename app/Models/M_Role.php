<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Role extends Model
{
    protected $table="roles";
    protected $primaryKey="id_role";
    protected $fillable=['role','created_at','updated_at'];

    public function utilisateurs()
    {
        return $this->hasMany(M_Utilisateur::class, 'id_role', 'id_role');
    }
}
