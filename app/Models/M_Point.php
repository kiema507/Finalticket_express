<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Point extends Model
{
    protected $table='points';
    protected $primaryKey='id_point';
    protected $fillable=['id_util','id_reserv','type','point','date_point'];
    public $timestamps = false;
}
