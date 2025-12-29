<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Passager extends Model
{
    protected $table ="passagers";
    protected $primaryKey="id_pas";
    protected $fillable =["type",'nom_pass','prenom_pass','telephone_pass',"created_at","updated_at"];
    public $timestamp=true;
}
