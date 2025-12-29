<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Compagnie;
use App\Models\M_Gare;
use App\Models\M_Historique;
use App\Models\M_Utilcomp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class C_Compagnies extends Controller
{
     public function __construct()  {
        $this->comp = new M_Compagnie();
        $this->gare = new M_Gare();
        $this->histo = new M_Historique();
        $this->utcomp = new M_Utilcomp();
    }

    public function index() {
        return response()->json(
            $this->comp::with('gares')
                ->orderBy('nom_comp')
                ->get()
        );
    }


    public function enregistrer(Request $request)
{
    // 🔹 Décoder les gares si elles arrivent en JSON
    if ($request->has('gares') && is_string($request->gares)) {
        $request->merge(['gares' => json_decode($request->gares, true)]);
    }

    // 🔹 Validation
    $request->validate([
        'nom_comp' => 'required|string|max:255',
        'adresse_comp' => 'required|string|max:255',
        'tele_com' => 'required|string|max:255',
        'gares' => 'required|array|min:1',
        'gares.*.nom_depart' => 'required|string|max:255',
        'gares.*.lieu_gare_dep' => 'required|string|max:255',
        'gares.*.nom_arrive' => 'required|string|max:255',
        'gares.*.lieu_gare_arriv' => 'required|string|max:255',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // 🔹 Vérifier si la compagnie existe
    $nomComp = trim($request->nom_comp);
    $exist = $this->comp::whereRaw('LOWER(nom_comp) = ?', [strtolower($nomComp)])->first();
    if ($exist) {
        return response()->json(['existe' => 'La compagnie existe déjà.']);
    }

    
    // Gérer le logo
if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
    $file = $request->file('photo');
    $filename = $file->getClientOriginalName();
    $file->move(public_path('bootstrap/img'), $filename);
    $logoPath = 'bootstrap/img/' . $filename;
} else {
    $logoPath = null;
}

    // 🔹 Création de la compagnie
    $compagnie = $this->comp::create([
        'nom_comp' => $nomComp,
        'adresse_comp' => trim($request->adresse_comp),
        'tele_com' => trim($request->tele_com),
        'id_util' => session()->get('id_util'),// ou auth()->id()
        'logo_comp' => $logoPath,
    ]);

    // 🔹 Historique
   $this->histo::create([
        'id_util' => session()->get('id_util'),
        'action' => 'Création',
        'operation' => "Création de la compagnie : {$compagnie->nom_comp}"
    ]);

    // 🔹 Enregistrer les gares
    foreach ($request->gares as $gare) {
        $gareCree = $compagnie->gares()->create([
            'nom_depart' => $gare['nom_depart'],
            'lieu_gare_dep' => $gare['lieu_gare_dep'],
            'nom_arrive' => $gare['nom_arrive'],
            'lieu_gare_arriv' => $gare['lieu_gare_arriv'],
        ]);

        $this->histo::create([
            'id_util' => session()->get('id_util'),
            'action' => 'Création',
            'operation' => "Ajout d'une gare : {$gareCree->nom_depart} → {$gareCree->nom_arrive} à la compagnie {$compagnie->nom_comp}"
        ]);
    }

    return response()->json(['message' => "Nouvel enregistrement effectué avec succès"]);
}



        
public function modifier(Request $request, $id)
{
    // Si les gares sont envoyées en JSON, on les décode
    if ($request->has('gares') && is_string($request->gares)) {
        $request->merge(['gares' => json_decode($request->gares, true)]);
    }

    // Validation
    $request->validate([
        'nom_comp' => 'required|string|max:255',
        'adresse_comp' => 'required|string|max:255',
        'tele_com' => 'required|string|max:255',
        'gares' => 'required|array|min:1',
        'gares.*.nom_depart' => 'required|string',
        'gares.*.lieu_gare_dep' => 'required|string',
        'gares.*.nom_arrive' => 'required|string',
        'gares.*.lieu_gare_arriv' => 'required|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    // Récupère la compagnie existante
    $compagnie = $this->comp::findOrFail($id);

    // ✅ ENREGISTRER les anciennes valeurs avant modification
    $ancienneValeur = [
        'nom_comp' => $compagnie->nom_comp,
        'adresse_comp' => $compagnie->adresse_comp,
        'tele_com' => $compagnie->tele_com,
        'logo_comp' => $compagnie->logo_comp,
        'gares' => $compagnie->gares()->get()->toArray()
    ];

    // 🔹 Gérer le logo (si un nouveau fichier est uploadé)
    if ($request->hasFile('photo')) {
        if (!empty($compagnie->logo_comp) && file_exists(public_path($compagnie->logo_comp))) {
            @unlink(public_path($compagnie->logo_comp));
        }

        $file = $request->file('photo');
        $filename = $file->getClientOriginalName();
        $file->move(public_path('bootstrap/img'), $filename);

        $compagnie->logo_comp = 'bootstrap/img/' . $filename;
    }

    // Mise à jour des autres champs
    $compagnie->nom_comp = $request->nom_comp;
    $compagnie->adresse_comp = $request->adresse_comp;
    $compagnie->tele_com = $request->tele_com;
    $compagnie->save();

    // Supprimer puis recréer les gares
    $compagnie->gares()->delete();
    foreach ($request->gares as $gare) {
        $compagnie->gares()->create($gare);
    }

    // ✅ ENREGISTRER les nouvelles valeurs
    $nouvelleValeur = [
        'nom_comp' => $compagnie->nom_comp,
        'adresse_comp' => $compagnie->adresse_comp,
        'tele_com' => $compagnie->tele_com,
        'logo_comp' => $compagnie->logo_comp,
        'gares' => $compagnie->gares()->get()->toArray()
    ];

    // 🔹 ENREGISTRE l’historique
    $this->histo::create([
        'id_util' => session()->get('id_util'),
        'action' => 'Modification',
        'operation' => "Modification de la compagnie {$ancienneValeur['nom_comp']} vers {$nouvelleValeur['nom_comp']}.",
        'details' => json_encode([
            'avant' => $ancienneValeur,
            'après' => $nouvelleValeur,
        ])
    ]);

    return response()->json(['message' => 'Mise à jour réussie.']);
}






    
public function supprimer($id) {
        // Vérifie si la compagnie existe
        $compagnie = $this->comp::find($id);

        if (!$compagnie) {
            return response()->json(['message' => 'Compagnie non trouvée.'], 404);
        }

        try {
            
            // Supprime la compagnie (et ses gares si relation cascade définie)
            $compagnie->delete();

            return response()->json(['message' => 'Compagnie supprimée avec succès.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la suppression.',
                'error' => $e->getMessage()
            ], 500);
        }
    }



public function deleteByCompagnie($id)
{
    // Supprimer les gares liées à la compagnie
    $deleted = $this->gare::where('compagnie_id', $id)->delete();

    if ($deleted) {
        // Insertion dans l'historique
    $this->histo::create([
            'id_util' =>session()->get('id_util'), // si utilisateur connecté
            'action' => 'Suppression des gares',
            'operation' => "Suppression de toutes les gares liées à la compagnie ID $id",
        ]);

        return response()->json(['message' => 'Gares supprimées'], 200);
    }

    return response()->json(['message' => 'Aucune gare supprimée'], 404);
}


public function gares($id)  {
    // Tu peux ajouter un contrôle d'existence de la compagnie si tu veux
     $gares = M_Gare::where('id_comp', $id)->get();
    return response()->json($gares);
}

public function compagnies(Request $request)
{
    // Validation des données
    $validated = $request->validate([
        'nom_util'        => 'required|string',
        'prenom_util'     => 'required|string',
        'email_util'      => 'nullable|email',
        'tel_util'        => 'required|string',
        'id_comp'         => 'required|integer|exists:compagnies,id_comp',
    ]);

    // Vérifie si le numéro de téléphone existe déjà
    $existe = $this->utcomp::where('tel_uc', $validated['tel_util'])->exists();

    if ($existe) {
        return response()->json([
            'existe' => "Cet identifiant <span class='text-danger'><u>{$validated['tel_util']}</u></span> existe déjà"
        ], 409); // 409 = Conflict
    }
//    dd($request->lieu_gare_dep, $request->lieu_gare_arriv);
    // Création de l'utilisateur
    $user = $this->utcomp::create([
        'nom_uc'     => $validated['nom_util'],
        'prenom_uc'  => $validated['prenom_util'],
        'email_uc'   => $validated['email_util'],
        'tel_uc'     => $validated['tel_util'],
        'mdp_uc'     => Hash::make('012345'),
        'statut_uc'  => 0,
        'id_comp'    => $validated['id_comp'],
        'lieux'      => $request->lieu_gare_dep ?? $request->lieu_gare_arriv,
    ]);

return response()->json([
    'success' => true,
    'message' => 'Utilisateur enregistré avec succès',
    'data' => $user // ou les données que tu veux renvoyer
], 201);
}


public function listercomputil()  {
    return response()->json($this->utcomp::with('compagnie')->get());
}

public function reinitialiser($id) {
       // Récupération de l'utilisateur avec ses relations
        $util = $this->utcomp::with('compagnie')->findOrFail($id);
    
        // Réinitialisation du mot de passe
        $util->update([
            'mdp_uc' => Hash::make('123456'),
        ]);
    
        // Historique de l'action
        $this->histo::create([
            'id_util'   => session()->get('id_util'),
            'action'    => 'Réinitialiser',
            'operation' => sprintf(
                "L'utilisateur %s %s, numéro %s, et rôle %s a été réinitialisé.",
                $util->nom_uc,
                $util->prenom_uc,
                $util->tel_uc,
                $util->compagnie->nom_comp ?? 'N/A'
            ),
        ]);
    
        // Retourner la liste des utilisateurs à jour
        $utilisateurs=$this->utcomp::with('compagnie')
        ->orderBy(
            $this->comp::select('nom_comp')
                ->whereColumn('compagnies.id_comp', 'util_comp.id_comp')
        )
        ->get();
    
        return response()->json($utilisateurs);
}

public function activer($id)
{
    // ✅ Récupère l'utilisateur connecté en session
    $userSessionId = session()->get('id_util');

    // ✅ Recherche l'utilisateur ciblé + sa compagnie
    $util = $this->utcomp::with('compagnie')->findOrFail($id);

    // ✅ Inverse le statut
    $newStatut = $util->statut_uc === 0 ? 1 : 0;
    $action = $newStatut === 1 ? 'Activer' : 'Désactiver';

    // ✅ Mise à jour en base
    $util->statut_uc = $newStatut;
    $util->save();

    // ✅ Historique de l'action
    $this->histo::create([
        'id_util' => $userSessionId,
        'action'  => $action,
        'operation' => sprintf(
            "Le compte de l'utilisateur %s %s (%s), rôle %s a été %s.",
            $util->nom_uc,
            $util->prenom_uc,
            $util->tel_uc,
            $util->compagnie->nom_comp ?? 'N/A',
            strtolower($action)
        ),
    ]);



    return response()->json(['success'=>"Compte activé/désactivé avec succès"]);
}



}
