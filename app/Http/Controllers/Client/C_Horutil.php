<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Horaire;
use App\Models\M_Hor_loc;
use App\Models\M_Bus;
use App\Models\M_Compagnie;
use App\Models\M_Historique;
use App\Models\M_Trajet;
use App\Models\M_Localite;

class C_Horutil extends Controller
{
        public function __construct()  {
        $this->hor = new M_Horaire();
        $this->hor_loc = new M_Hor_loc();
        $this->bus = new M_Bus();
        $this->comp = new M_Compagnie();
        $this->histo = new M_Historique();
        $this->trajet = new M_Trajet();
        $this->loc = new M_Localite();
        }

        public function util(){
    
        $horaires = $this->hor::with([
            'bus.compagnie',
            'trajet',
            'localites' => function ($q) {
                $q->select('id_hor_loc', 'id_hor', 'ordre_loc', 'nom_loc', 'prix_aller', 'prix_aller_retour', 'distance');
            }
        ])
        ->orderBy('heure')
        ->get()
        ->unique('heure') // garder un seul horaire par heure
        ->values(); // réindexer proprement

        return response()->json($horaires);
        }

    public function horairelocal($id)
    {
        
        $horaire = $this->hor::with(['localites' => function($query){
            $query->orderBy('nom_loc');
        }])->findOrFail($id);

        $localites = $horaire->localites->map(function($loc){
            return [
                'id_loc' => $loc->id_loc,
                'nom_loc' => $loc->nom_loc,
                'distance'    =>$loc->pivot->distance
            ];
        });
        
        return response()->json($localites);
    }

    public function getTrajetsParLocalite($id)  {
            // Soit tu récupères le trajet direct lié à la localité :
        $localite = M_Localite::with('trajet')->findOrFail($id);

        return response()->json([
            [
                'id_trajet' => $localite->trajet->id_trajet,
                'depart' => $localite->trajet->depart_trajet,
                'arrive' => $localite->trajet->arrive_trajet,
                'distance'=>$localite->trajet->distance
            ]
        ]);
    }

    public function getCompagniesParTrajet($id_trajet){
        $companies = $this->comp::whereHas('bus.horaires', function ($query) use ($id_trajet) {
            $query->where('id_trajet', $id_trajet);
        })
        ->distinct('id_comp') // Ensure distinct companies based on their ID
        ->select('id_comp', 'nom_comp') // Select the required columns
        ->get(); // Get the collection of Company objects

        return response()->json($companies);
    }

    public function getTarif($id_hor, $id_loc)
    {
        $horloc = $this->hor_loc::where('id_hor', $id_hor)
        ->where('id_loc', $id_loc)
        ->first();
        return response()->json($horloc);

        // return response()->json(['prix' => $tarif->prix]);
    }

}
