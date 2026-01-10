<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Notification extends Model
{
    protected $table='notifications';
    protected $fillable = ['titre', 'contenu', 'est_lue','created_at','updated_at'];
    public $timestamps = true;
}
