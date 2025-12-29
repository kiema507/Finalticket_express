<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Reservation extends Model
{
    protected $table='reservations';
    protected $primaryKey='id_reserv';
   // protected $fillable=['id_hor','qr_code','numero_place','billet','statut','date_reserv','id_pas','id_fact','id_util','id_loc','created_at','updated_at'];
    protected $fillable = [
    'id_hor',
    'id_util',
    'id_pas',
    'id_fact',
    'id_loc',
    'date_reserv',
    'numero_place',
    'billet',
    'statut',
    'qr_code', // 👈 obligatoire
    'created_at','updated_at'
];

    public $timestamps = true; 




    public function horaire()
    {
        return $this->belongsTo(M_Horaire::class, 'id_hor', 'id_hor');
    }

    public function passager()
    {
        return $this->belongsTo(M_Passager::class, 'id_pas', 'id_pas');
    }

    public function utilisateur()
    {
        return $this->belongsTo(M_Utilisateur::class, 'id_util', 'id_util');
    }

public function paiement()
{
    return $this->hasOne(M_Paiement::class, 'id_reserv', 'id_reserv');
}



    public function facture()
    {
        return $this->belongsTo(M_Facture::class, 'id_fact', 'id_fact');
    }

    public function local()
    {
        return $this->belongsTo(M_localite::class, 'id_loc', 'id_loc');
    }

}
