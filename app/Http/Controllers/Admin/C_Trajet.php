<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Localite;
use App\Models\M_Trajet;
use App\Models\M_Historique;

class C_Trajet extends Controller
{
        protected $trajet;
        protected $local;
        protected $histo;

    public function __construct()  {
        $this->trajet= new M_Trajet();
        $this->local = new M_Localite();
        $this->histo = new M_Historique();
    }

    public function index()  {
          $trajets = $this->trajet::with('localites')->get();
          return response()->json($trajets);
    }

   public function enregistrer(Request $request)
{
    $validated = $request->validate([
        'depart_trajet' => 'required|string|max:255',
        'arrive_trajet' => 'required|string|max:255',
        'distance' => 'required|numeric',
        'localites' => 'required|array|min:1',
        'localites.*.nom_loc' => 'required|string|max:255',
    ]);

    $existe = M_Trajet::where('depart_trajet', $validated['depart_trajet'])
                ->where('arrive_trajet', $validated['arrive_trajet'])
                ->first();

    if ($existe) {
        return response()->json(['existe' => 'Ce trajet existe déjà.'], 409);
    }

    $trajet = M_Trajet::create([
        'depart_trajet' => $validated['depart_trajet'],
        'arrive_trajet' => $validated['arrive_trajet'],
        'distance' => $validated['distance'],
        'id_util'=>session()->get('id_util'),
    ]);

    // ✅ Sécurité : on vérifie la vraie clé primaire
    if (!$trajet || !$trajet->id_trajet) {
        return response()->json(['erreur' => 'Erreur lors de l’enregistrement du trajet.'], 500);
    }

    // ✅ Enregistre les localités avec la bonne clé primaire
    foreach ($validated['localites'] as $index => $localite) {
        M_Localite::create([
            'id_trajet' => $trajet->id_trajet,
            'nom_loc' => $localite['nom_loc'],
            'ordre_loc' => $index + 1,
        ]);
    }

    $this->histo::create([
        'id_util'=>session()->get('id_util'),
        'action' => 'Ajout Trajet',
        'operation' => 'Trajet de ' . $trajet->depart_trajet . ' à ' . $trajet->arrive_trajet .
                        ' avec ' . count($validated['localites']) . ' localités.',
    ]);

    return response()->json(['message'=>"Nouvel enregistrement effectue avec success"], 201);
}

public function modifier(Request $request,$id)
{
    $validated = $request->validate([
        'id_trajet' => 'nullable|integer|exists:trajets,id_trajet',
        'depart_trajet' => 'required|string|max:255',
        'arrive_trajet' => 'required|string|max:255',
        'distance' => 'required|numeric',
        'localites' => 'required|array|min:1',
        'localites.*.nom_loc' => 'required|string|max:255',
    ]);

    // Vérifie si on est en mode modification
    if (isset($validated['id_trajet'])) {
        $trajet = $this->trajet::find($id);

        // Vérifie l'unicité seulement si depart ou arrive changent
        $existe = $this->trajet::where('depart_trajet', $validated['depart_trajet'])
            ->where('arrive_trajet', $validated['arrive_trajet'])
            ->where('id_trajet', '!=', $trajet->id_trajet)
            ->first();

        if ($existe) {
            return response()->json(['existe' => 'Ce trajet existe déjà.'], 200);
        }

        // Mise à jour du trajet
        $trajet->update([
            'depart_trajet' => $validated['depart_trajet'],
            'arrive_trajet' => $validated['arrive_trajet'],
            'distance' => $validated['distance'],
        ]);

        // Supprime les anciennes localités
        $this->local::where('id_trajet', $trajet->id_trajet)->delete();

        // Réinsertion des nouvelles localités
        foreach ($validated['localites'] as $index => $localite) {
            $this->local::create([
                'id_trajet' => $trajet->id_trajet,
                'nom_loc' => $localite['nom_loc'],
                'ordre_loc' => $index + 1,
            ]);
        }

        // Historique
        $this->histo::create([
            'id_util' => session()->get('id_util'),
            'action' => 'Modification Trajet',
            'operation' => 'Modification du trajet de ' . $trajet->depart_trajet . ' à ' . $trajet->arrive_trajet .
                           ' avec ' . count($validated['localites']) . ' localités.',
        ]);

          $trajets = $this->trajet::with('localites')->get();
          return response()->json($trajets);

    } else {
        // Création (ajout) de nouveau trajet
        $existe = $this->trajet::where('depart_trajet', $validated['depart_trajet'])
            ->where('arrive_trajet', $validated['arrive_trajet'])
            ->first();

        if ($existe) {
            return response()->json(['existe' => 'Ce trajet existe déjà.'], 200);
        }

        $trajet = $this->trajet::create([
            'depart_trajet' => $validated['depart_trajet'],
            'arrive_trajet' => $validated['arrive_trajet'],
            'distance' => $validated['distance'],
            'id_util' => session()->get('id_util'),
        ]);

        if (!$trajet || !$trajet->id_trajet) {
            return response()->json(['erreur' => 'Erreur lors de l’enregistrement du trajet.'], 500);
        }

        foreach ($validated['localites'] as $index => $localite) {
            $this->local::create([
                'id_trajet' => $trajet->id_trajet,
                'nom_loc' => $localite['nom_loc'],
                'ordre_loc' => $index + 1,
            ]);
        }

        $this->histo::create([
            'id_util' => session()->get('id_util'),
            'action' => 'Ajout Trajet',
            'operation' => 'Trajet de ' . $trajet->depart_trajet . ' à ' . $trajet->arrive_trajet .
            ' avec ' . count($validated['localites']) . ' localités.',
        ]);

          
          return response()->json(['message'=>"Nouvel enregistrement effectue avec succes"]);
    }
}

public function supprimertrajet($id)  {
    $trajet = M_Trajet::find($id);
    if (!$trajet) {
        return response()->json(['message' => 'Trajet introuvable.'], 404);
    }

    M_Localite::where('id_trajet', $id)->delete();
    $trajet->delete();

    return response()->json(['message' => 'Trajet et localités supprimés.'], 200);
}

public function supprimerLocalitesDuTrajet($id)
{
    $trajet = M_Trajet::find($id);
    if (!$trajet) {
        return response()->json(['message' => 'Trajet introuvable.'], 404);
    }

    M_Localite::where('id_trajet', $id)->delete();

    return response()->json(['message' => 'Localités supprimées.'], 200);
}


public function getLocalites()
{
    $trajets =M_Trajet::with('localites')->get();

    $formatted = $trajets->map(function ($t) {
        return [
            'id_trajet' => $t->id_trajet,
            'label' => $t->depart_trajet . ' - ' . $t->arrive_trajet,
            'localites' => $t->localites
        ];
    });

    return response()->json($formatted);
}



public function getLocalitesByTrajet($id)
{
    $localites = M_Localite::where('id_trajet', $id)->get();

    return response()->json([
        'success' => true,
        'data' => $localites
    ], 200);
}

public function getTrajets($id)
{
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


}
