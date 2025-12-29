<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\M_Horaire;
use App\Models\M_Hor_loc;
use App\Models\M_Bus;
use App\Models\M_Compagnie;
use App\Models\M_Historique;
use App\Models\M_Trajet;

class C_Horaire extends Controller
{
        public function __construct()  {
        $this->hor = new M_Horaire();
        $this->hor_loc = new M_Hor_loc();
        $this->bus = new M_Bus();
        $this->comp = new M_Compagnie();
        $this->histo = new M_Historique();
        $this->trajet = new M_Trajet();
        }

        public function unique(){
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

        public function index()  {
            $horaires = $this->hor::with([
                'bus.compagnie',      // bus et sa compagnie
                'trajet',             // trajet lié
                'localites' => function($q) {
            $q->select('id_hor_loc', 'id_hor', 'ordre_loc', 'nom_loc', 'prix_aller', 'prix_aller_retour', 'distance');
        }           // localites liées via horloc avec pivot
            ])->get();

            return response()->json($horaires);
        }


    public function enregistrer(Request $request) {
        $validated = $request->validate([
            'marque' => 'required|string|max:255',
            'limite' => 'required|integer|min:1',
            'capacite' => 'required|integer|min:1',
            'heure' => 'required',
            'id_comp' => 'required|exists:compagnies,id_comp',
            'id_trajet' => 'required|exists:trajets,id_trajet',
            'localites' => 'required|array|min:1',
            'localites.*.id_loc' => 'required|exists:localites,id_loc',
            'localites.*.prix_aller' => 'required|numeric|min:0',
            'localites.*.prix_aller_retour' => 'required|numeric|min:0',
            'localites.*.distance' => 'required|numeric|min:0',
        ]);

        $heure = Carbon::parse($validated['heure'])->format('H:i:s');

    $horaireExistant = $this->hor::where('id_trajet', $validated['id_trajet'])
        ->where('heure', $heure)
        ->first();

    if ($horaireExistant) {
        return response()->json([
            'message' => 'Un bus est déjà programmé pour ce trajet à cette heure.',
        ]);
    }

    // C'est ici qu'on corrige : on récupère le trajet avec l'ID
    $trajet = $this->trajet::findOrFail($validated['id_trajet']);

        $compagnie = $this->comp::findOrFail($validated['id_comp']);
        $prefix = strtoupper(Str::substr($compagnie->nom_comp, 0, 4));

        $lastBus = $this->bus::where('numero_bus', 'LIKE', $prefix . '%')
            ->orderByDesc('id_bus')->first();

        $newNumber = ($lastBus && preg_match('/\d+$/', $lastBus->numero_bus, $matches)) 
            ? intval($matches[0]) + 1 
            : 1;

        $newNumeroBus = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    

        $bus = $this->bus::create([
            'numero_bus' => $newNumeroBus,
            'marque' => $validated['marque'],
            'limite' => $validated['limite'],
            'capacite' => $validated['capacite'],
            'id_comp' => $validated['id_comp'],
            'id_util' => session()->get('id_util'),
        ]);

        $hor = $this->hor::create([
            'id_bus' => $bus->id_bus,
            'id_trajet' => $validated['id_trajet'],
            'id_util' => session()->get('id_util'),
            'heure' => $validated['heure'],
        ]);

        foreach ($validated['localites'] as $loc) {
            $this->hor_loc::create([
                'id_loc' => $loc['id_loc'],
                'id_hor' => $hor->id_hor,
                'prix_aller' => $loc['prix_aller'],
                'prix_aller_retour' => $loc['prix_aller_retour'],
                'distance' => $loc['distance'],
            ]);
        }

        // 🔵 Enregistrement dans l'historique
        $this->histo::create([
            'id_util' => session()->get('id_util'),
            'action' => 'Ajout',
            'operation' => "Ajout du bus $newNumeroBus pour le trajet {$trajet->depart_trajet} → {$trajet->arrive_trajet} à {$validated['heure']}",
        ]);

        return response()->json(['message' => 'Bus enregistré avec succès'], 201);
    }


    public function getLocalitesByHoraire($id_horaire)
    {
        // return response()->json($horlocs);
            $horaire = $this->hor::with(['localites' => function($query){
            $query->orderBy('nom_loc');
        }])->findOrFail($id_horaire);

        // tu peux transformer comme tu veux
        $localites = $horaire->localites->map(function($loc){
            return [
                'id_loc' => $loc->id_loc,
                'nom_loc' => $loc->nom_loc,
                'prix_aller' => $loc->pivot->prix_aller,
                'prix_retour' => $loc->pivot->prix_aller_retour,
                'distance'    =>$loc->pivot->distance
            ];
        });

        return response()->json($localites);


    }


    public function getCompagniesParTrajet($id_trajet)
    {

        $companies = $this->comp::whereHas('bus.horaires', function ($query) use ($id_trajet) {
        $query->where('id_trajet', $id_trajet);})
        ->distinct('id_comp') // Ensure distinct companies based on their ID
        ->select('id_comp', 'nom_comp') // Select the required columns
        ->get(); // Get the collection of Company objects

        return response()->json($companies);
    
    }

    public function getprix($id_hor, $id_loc) {
        $horloc = $this->hor_loc::where('id_hor', $id_hor)
        ->where('id_loc', $id_loc)
        ->first();
        return response()->json($horloc);
    }


    public function update(Request $request, $id)
{
    $horaire = $this->hor::findOrFail($id);

    $request->validate([
        'capacite' => 'required|integer',
        'marque' => 'nullable|string',
        'limite' => 'required|integer',
        'heure' => 'required',
       'compagnie_id' => 'required|exists:compagnies,id_comp',
        'trajet_id' => 'required|exists:trajets,id_trajet',
        'localites' => 'required|array',
    ]);

    // 🚌 Mise à jour du Bus
    $bus = $horaire->bus;
    $bus->capacite = $request->capacite;
    $bus->marque = $request->marque;
    $bus->limite = $request->limite;
    $bus->id_comp = $request->compagnie_id;
    $bus->save();

    // 🕒 Mise à jour de l'horaire
    $horaire->heure = $request->heure;
    $horaire->id_trajet = $request->trajet_id;
    $horaire->save();

    // 📍 Mise à jour des localités associées (suppression + recréation)
    $horaire->localites()->delete();

    foreach ($request->localites as $index => $loc) {
        $horaire->localites()->create([
            'ordre_loc' => $index + 1,
            'nom_loc' => $loc['nom_loc'],
            'prix_aller' => $loc['prix_aller'] ?? 0,
            'prix_aller_retour' => $loc['prix_aller_retour'] ?? 0,
            'distance' => $loc['distance'] ?? 0,
            'id_trajet' => $request->trajet_id, // ✅ Correction ici
        ]);
    }

    return response()->json([
        'message' => 'Horaire mis à jour avec succès',
        'horaire' => $horaire->load('bus.compagnie', 'trajet', 'localites'),
    ]);
}


}
