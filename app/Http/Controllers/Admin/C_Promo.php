<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Promo;
use App\Models\M_Historique;
use Carbon\Carbon;

class C_Promo extends Controller
{
    public function __construct()  {
        $this->promo = new M_Promo();
        $this->histo = new M_Historique();
    }

    public function index()  {
        return response()->json($this->promo::with('compagnie')->orderby('created_at','ASC')->get());
    }

    public function enregistrer(Request $request)
    {
        // 1️⃣ Validation (avec messages personnalisés en option)
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_remise' => 'required|in:pourcentage,montant',
            'remise' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'id_comp' => 'required|integer|exists:compagnies,id_comp',
        ]);

        // 2️⃣ Vérification d’un chevauchement de période (optimisée)
        $promoExistante = $this->promo::where('id_comp', $validated['id_comp'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('date_debut', [$validated['date_debut'], $validated['date_fin']])
                ->orWhereBetween('date_fin', [$validated['date_debut'], $validated['date_fin']])
                ->orWhere(function ($sub) use ($validated) {
                    $sub->where('date_debut', '<=', $validated['date_debut'])
                        ->where('date_fin', '>=', $validated['date_fin']);
                });
            })
            ->exists(); // ✅ plus rapide que ->first()

        if ($promoExistante) {
            return response()->json([
                'existe' => "⚠️ Une promotion existe déjà pour cette compagnie sur cette période."
            ], 409); // Code HTTP 409 = Conflit
        }

        // 3️⃣ Création de la promotion
        $promo = $this->promo::create($validated);

        // 4️⃣ Ajout à l’historique (avec sécurité session)
        $id_util = session('id_util') ?? auth()->id() ?? null;

        if ($id_util) {
            $this->histo::create([
                'id_util' => $id_util,
                'action' => 'Création de promotion',
                'operation' => sprintf(
                    "Création de la promotion « %s » (%s : %s → %s) pour la compagnie #%d",
                    $promo->titre,
                    $promo->type_remise === 'pourcentage' ? 'Remise %' : 'Montant',
                    $promo->remise,
                    $promo->date_fin,
                    $promo->id_comp
                ),
            ]);
        }

        // 5️⃣ Réponse JSON propre
        return response()->json([
            'message' => '✅ Promotion enregistrée avec succès et ajoutée à l’historique.',
            'data' => $promo,
        ], 201); // Code HTTP 201 = Created
    }


    // ✅ Modification d'une promotion
    public function modifier(Request $request, $id_prom)
    {
        // On récupère la promotion à modifier
        $promo = $this->promo::find($id_prom);

        if (!$promo) {
            return response()->json(['message' => 'Promotion non trouvée'], 404);
        }

        // On met à jour les champs
        $promo->update($request->all());

        // Enregistrement dans l’historique
        $id_util = session('id_util') ?? auth()->id() ?? null;

        if ($id_util) {
            $this->histo::create([
                'id_util' => $id_util,
                'action' => 'Modification de promotion',
                'operation' => sprintf(
                    "Modification de la promotion « %s » (%s : %s → %s) pour la compagnie #%d",
                    $promo->titre,
                    $promo->type_remise === 'pourcentage' ? 'Remise %' : 'Montant',
                    $promo->remise,
                    $promo->date_fin,
                    $promo->id_comp
                ),
            ]);
        }

        return response()->json([
            'message' => 'Promotion modifiée avec succès',
            'promo' => $promo
        ]);
    }


    public function afficherpromos() {
    $today = Carbon::today();

$promotions = $this->promo::with([
    'compagnie',
    'bus.horaires.trajet',
    'bus.horaires.horlocs.localite' // <- ici
])
->whereDate('date_debut', '<=', $today)
->whereDate('date_fin', '>=', $today)
->get()
->map(function($promo) {
    foreach ($promo->bus as $bus) {
        foreach ($bus->horaires as $horaire) {
            foreach ($horaire->horlocs as $horloc) {
                // Prix initial
                $horloc->prix_initial = $horloc->prix_aller;

                // Calcul du prix promo
                if($promo->type_remise === 'pourcentage') {
                    $horloc->prix_promo = $horloc->prix_aller - ($horloc->prix_aller * $promo->remise / 100);
                } else {
                    $horloc->prix_promo = $horloc->prix_aller - $promo->remise;
                }

                // Ajouter le nom de la localité
                $horloc->nom_loc = $horloc->localite ? $horloc->localite->nom_loc : '';
            }
        }
    }
    return $promo;
});


    return response()->json($promotions);
}



// public function afficherpromos() {
//     $today = Carbon::today();

//     // Récupération et calcul des prix promo
//     $promotions = $this->promo::with(['compagnie', 'bus.horaires.trajet', 'bus.horaires.horlocs'])
//         ->whereDate('date_debut', '<=', $today)
//         ->whereDate('date_fin', '>=', $today)
//         ->get()
//         ->map(function($promo) {
//             foreach ($promo->bus as $bus) {
//                 foreach ($bus->horaires as $horaire) {
//                     foreach ($horaire->horlocs as $horloc) {
//                         // Calcul du prix après remise
//                         if($promo->type_remise === 'pourcentage') {
//                             $horloc->prix_promo = $horloc->prix_aller - ($horloc->prix_aller * $promo->remise / 100);
//                         } else {
//                             $horloc->prix_promo = $horloc->prix_aller - $promo->remise;
//                         }
//                     }
//                 }
//             }
//             return $promo;
//         });

//     // Retourner les promotions filtrées et calculées
//     return response()->json($promotions);
// }

}
