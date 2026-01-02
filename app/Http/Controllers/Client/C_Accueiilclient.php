<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Localite;
use App\Models\M_Trajet;
use App\Models\M_Historique;
use App\Models\M_Horaire;
use App\Models\M_Utilisateur;
use Carbon\Carbon; // N'oublie pas d'importer Carbon
use App\Models\M_Compagnie;
use App\Models\M_Hor_loc;

class C_Accueiilclient extends Controller
{
     protected $trajet;
        protected $local;
        protected $histo;

    public function __construct()  {
        $this->trajet= new M_Trajet();
        $this->local = new M_Localite();
        $this->histo = new M_Historique();
        $this->hor = new M_Horaire();
        $this->util = new M_Utilisateur();
        $this->comp = new M_Compagnie();
        $this->horloc = new M_Hor_loc();
    }

    public function index()  {
          $trajets = $this->trajet::with('localites')->get();
          return response()->json($trajets);
    }


    public function getLocalitesParTrajet($id)
    {
        // Vérifie si le trajet existe
        $trajet =  $this->trajet::with('localites')->find($id);

        if (!$trajet) {
            return response()->json([
                'status' => false,
                'message' => 'Trajet non trouvé'
            ], 404);
        }

        // Récupère les localités liées au trajet
        $localites = $trajet->localites;

        return response()->json([
            'status' => true,
            'data' => $localites
        ]);
    }


  public function liste() {
        return response()->json(
            $this->comp::with('gares')
                ->orderBy('nom_comp')
                ->get()
        );
    }


    public function rechercherHoraires($trajetId, $localiteId)
    {
    $horaires = $this->hor::with([
            'bus.compagnie',
            'localites'
        ])
        ->where('id_trajet', $trajetId)
        ->whereHas('localites', function ($query) use ($localiteId) {
            $query->where('localites.id_loc', $localiteId); // ✅ Correction ici
        })
        ->get();

        return response()->json([
            'status' => true,
            'data' => $horaires
        ]);
    }


    public function currentUser(Request $request)
    {
        // Récupérer l'id utilisateur depuis la session
        $id = session()->get('id_util');

        if (!$id) {
            // Pas d'id en session, donc non authentifié
            return response()->json(null, 401);
        }

        // Récupérer l'utilisateur via le modèle (assure-toi que $this->util est bien défini)
        $util = $this->util::find($id);

        if (!$util) {
            // Utilisateur introuvable
            return response()->json(null, 404);
        }

        // Retourner les informations souhaitées
        return response()->json([
            'id' => $util->id_util,
            'nom' => $util->nom ?? null,          // exemple d’autres infos
            'email' => $util->email ?? null,
            // ajoute ici d'autres champs utiles
        ]);
    }



    public function deconnexion(Request $request) {
        $id_util = session('id_util');

        if ($id_util) {
            // Enregistrer l'historique
            $dateHeure = Carbon::now()->format('d/m/Y à H:i');
            $ip = $request->ip();

            $this->histo::create([
                    'id_util' => $id_util,
                    'action' => 'Déconnexion',
                    'operation' => "le {$dateHeure} depuis {$ip}",
                ]);
            }
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return response()->json(['message' => 'Déconnexion effectuée avec succès.'], 200);
    }


      public function trajets()  {
            $horaires = $this->hor::with([
                'bus.compagnie',      // bus et sa compagnie
                'trajet',             // trajet lié
                'localites' => function($q) {
            $q->select('id_hor_loc', 'id_hor', 'ordre_loc', 'nom_loc', 'prix_aller', 'prix_aller_retour', 'distance');
        }           // localites liées via horloc avec pivot
            ])->get();

            return response()->json($horaires);
        }



        public function getCompagniesByLocalite($id_loc)
        {
            $compagnies = $this->comp::select('compagnies.id_comp', 'compagnies.nom_comp')
                ->join('bus', 'bus.id_comp', '=', 'compagnies.id_comp')
                ->join('horaires', 'horaires.id_bus', '=', 'bus.id_bus')
                ->join('horloc', 'horloc.id_hor', '=', 'horaires.id_hor')
                ->where('horloc.id_loc', $id_loc)
                ->distinct()
                ->get();

            return response()->json($compagnies);
        }


        public function getHoraires($id_loc, $id_comp)
        {
            $horaires = $this->hor::select('horaires.id_hor', 'horaires.heure')
                ->join('bus', 'bus.id_bus', '=', 'horaires.id_bus')
                ->join('horloc', 'horloc.id_hor', '=', 'horaires.id_hor')
                ->where('horloc.id_loc', $id_loc)
                ->where('bus.id_comp', $id_comp)
                ->distinct()
                ->orderBy('horaires.heure')
                ->get();

            return response()->json($horaires);
        }



    public function getTrajetsByCompany($id)
    {
        $compagnie = $this->comp::findOrFail($id);

        // Récupère tous les trajets pour cette compagnie
        $trajets = $compagnie->bus
            ->flatMap(fn ($bus) => $bus->horaires)
            ->map(fn ($horaire) => $horaire->trajet)
            ->unique('id_trajet')
            ->values();

        return response()->json($trajets);
    }


    public function byTrajet($id_trajet)
{

// $horlocs = M_Hor_loc::whereHas('horaire', function ($q) use ($id_trajet) {
//         $q->where('id_trajet', $id_trajet);
//     })
//     ->with('localite')
//     ->get();

$horlocs = M_Hor_loc::whereHas('horaire', function($q) use ($id_trajet) {
    $q->where('id_trajet', $id_trajet);
})    ->distinct()
->with(['localite', 'horaire']) // charger seulement localite et horaire
->get();


    return response()->json($horlocs);
}


public function getHorlocs() {

$horlocs = M_Hor_loc::whereHas('horaire', function($q) use ($id_trajet) { $q->where('id_trajet', $id_trajet);})
->with(['localite', 'horaire']) // charger seulement localite et horaire
->get();

    return response()->json($horlocs);
}

public function rechercher($id_trajet)
{
    $horaires = M_Horaire::with([
        'trajet',                  // 🔹 Ajouté ici
        'bus.compagnie',
        'horlocs.localite'
    ])
    ->where('id_trajet', $id_trajet)
    ->get();

    $resultats = [];

    foreach ($horaires as $h) {
        $resultats[] = [
            'compagnie' => optional($h->bus->compagnie)->nom_comp,
            'depart_trajet' => optional($h->trajet)->depart_trajet,
            'arrive_trajet' => optional($h->trajet)->arrive_trajet,
            'heure' => $h->heure,
            'prix' => $h->horlocs->first()->prix_aller ?? 0,
            'localites' => $h->horlocs->map(function ($hl) {
                return [
                    'id_hor_loc' => $hl->id_hor_loc,
                    'ordre_loc' => $hl->ordre_loc,
                    'nom_loc' => optional($hl->localite)->nom_loc,
                    'prix_aller' => $hl->prix_aller,
                    'prix_aller_retour' => $hl->prix_aller_retour,
                    'distance' => $hl->distance,
                ];
            })->toArray(),
        ];
    }

    return response()->json(['data' => $resultats]);
}




public function totaltrajetclient()  {
    return response()->json(M_Trajet::count());
}

public function totalcompagnieclient()  {
    return response()->json(M_Compagnie::count());
}


public function accueil($id)  {
    //
}




}
