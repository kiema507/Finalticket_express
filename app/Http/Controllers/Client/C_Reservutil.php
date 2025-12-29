<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Horaire;
use App\Models\M_Bus;
use App\Models\M_Trajet;
use App\Models\M_Localite;
use App\Models\M_Hor_loc;
use App\Models\M_Reservation;
use App\Models\M_Passager;
use App\Models\M_Paiement;
use App\Models\M_Facture;
use App\Models\M_Utilisateur;
use Endroid\QrCode\Builder\Builder;
use Carbon\Carbon;


class C_Reservutil extends Controller
{
     public function __construct()  {
       $this->bus   = new M_Bus();
       $this->hor   = new M_Horaire();
       $this->tra   = new M_Trajet();
       $this->reser = new M_Reservation();
       $this->pass  = new M_Passager();
       $this->paie  = new M_Paiement();
       $this->fact  = new M_Facture();
       $this->util  = new M_Utilisateur();
    }

    public function index() {

     $reservations = $this->reser::with(['horaire','horaire.bus.compagnie.gares','horaire.trajet', 'local','facture','paiement','passager'])->get();
     return response()->json($reservations);
    }

       public function verifierDate(Request $request)
        {
            $request->validate([
                'id_hor' => 'required|exists:horaires,id_hor',
                'date_depart' => 'required|date',
            ]);

            [$horaire, $limite, $nbReservations] = $this->checkDisponibilite($request->id_hor, $request->date_depart);

            if ($nbReservations >= $limite) {
                return response()->json([
                    'message' => 'La limite de places est atteinte pour cette date.'
                ], 422);
            }

            return response()->json([
                'message' => 'Date disponible.'
            ]);
        }
}
