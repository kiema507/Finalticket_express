<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Paiement extends Model
{
    protected $table ="paiements";
    protected $primaryKey="id_paie";
    protected $fillable =["id_reserv",'montant_paie','date_paie','num_paie','mode_paie','statut_paie','code_paie',"created_at","updated_at"];
    public $timestamp=true;

    public function reservation()
    {
        return $this->belongsTo(M_Reservation::class, 'id_reserv', 'id_reserv');
    }
}
