<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Horaire;
use App\Models\M_Reservation;
use App\Models\M_Passager;
use App\Models\M_Facture;
use App\Models\M_Paiement;
use App\Models\M_Notification;
use App\Models\M_Utilisateur;
use App\Models\M_Compagnie;
use App\Models\M_Hor_loc;
use App\Models\M_Bus;
use App\Models\M_Localite;
use App\Models\M_Point;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;



use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;




class C_Traitementclient extends Controller
{
    protected $notif;
    /**
     * 📌 API: Vérifier disponibilité date + heure + places
     */
    public function checkDisponibilite(Request $request)
    {
        $request->validate([
            'id_hor' => 'required|exists:horaires,id_hor',
            'date_reserv' => 'required|date',
            'heure' => 'required'
        ]);

        try {
            $this->checkDisponibiliteInterne(
                $request->id_hor,
                $request->date_reserv,
                $request->heure
            );
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Disponibilité validée'
        ]);
    }

    /**
     * 📌 Enregistrer une réservation complète
     */
public function enregistrerReservation(Request $request)
{
    $data = $request->validate([
        'id_comp' => 'required|exists:compagnies,id_comp',
        'id_trajet' => 'required|exists:trajets,id_trajet',
        'id_hor_loc' => 'required|exists:horloc,id_hor_loc',
        'id_hor' => 'required|exists:horaires,id_hor',
        'date_reserv' => 'required|date',
        'heure' => 'required',
        'passager_nom' => 'nullable|string|required_if:passenger_type,autre',
        'passager_prenom' => 'nullable|string|required_if:passenger_type,autre',
        'passager_tel' => 'nullable|string',
        'passenger_type' => 'required|in:moi,autre',
        'mode_paiement' => 'required|string',
        'numero_transfert' => 'required|string',
        'code_otp' => 'required|string',
        'prix' => 'required|numeric',
        'billet' => 'required|in:aller,aller_retour',
        'id_loc'        => 'required|exists:localites,id_loc',
    ]);

    try {
        // 🔹 Horaire et compagnie
        $horaire = M_Horaire::with(['bus.compagnie', 'trajet'])->findOrFail($data['id_hor']);
        $compagnie = $horaire->bus->compagnie;
        $nomCompagnie = $compagnie->nom_comp;

        // 🔹 Facture
        $annee = now()->year;
        $cpt = M_Facture::where('id_comp', $compagnie->id_comp)
            ->where('annee', $annee)->max('cpt') ?? 0;

        $facture = M_Facture::create([
            'id_comp' => $compagnie->id_comp,
            'cpt' => $cpt + 1,
            'annee' => $annee,
            'num_fact' => sprintf(
                'TE/%s%04d/%d',
                strtoupper(substr($nomCompagnie, 0, 4)),
                $cpt + 1,
                $annee
            ),
        ]);

        // 🔹 Passager
        if ($data['passenger_type'] === 'autre') {
            $passager = M_Passager::create([
                'type' => 'autres',
                'nom_pass' => $data['passager_nom'],
                'prenom_pass' => $data['passager_prenom'],
                'telephone_pass' => $data['passager_tel'] ?? '',
            ]);
        } else {
            $user = M_Utilisateur::findOrFail(session()->get('id_util'));
            $passager = M_Passager::create([
                'type' => 'moi-meme',
                'nom_pass' => $user->nom_util,
                'prenom_pass' => $user->prenom_util,
                'telephone_pass' => $user->tel_util ?? '',
            ]);
        }

        // 🔹 Numéro de place
        $limite = $horaire->bus->limite;
        $places = M_Reservation::where('id_hor', $horaire->id_hor)
            ->where('date_reserv', $data['date_reserv'])
            ->pluck('numero_place')->toArray();

        $numeroPlace = collect(range(1, $limite))
            ->first(fn($n) => !in_array(str_pad($n, 2, '0', STR_PAD_LEFT), $places));

        if (!$numeroPlace) {
            throw new \Exception('Aucune place disponible');
        }

        $numeroPlaceStr = str_pad($numeroPlace, 2, '0', STR_PAD_LEFT);

        // 🔹 Réservation
        $reservation = M_Reservation::create([
            'id_hor' => $horaire->id_hor,
            'id_util' => session()->get('id_util'),
            'id_pas' => $passager->id_pas,
            'id_fact' => $facture->id_fact,
            'id_loc' => $data['id_hor_loc'],
            'date_reserv' => $data['date_reserv'],
            'numero_place' => $numeroPlaceStr,
            'billet' => $data['billet'],
            'statut' => 'En attente',
        ]);

        // 🔹 Paiement
        $paiement = M_Paiement::create([
            'id_reserv' => $reservation->id_reserv,
            'montant_paie' => $data['prix'],
            'date_paie'     => now()->toDateString(),
            'mode_paie' => $data['mode_paiement'],
            'num_paie' => $data['numero_transfert'],
            'code_paie' => $data['code_otp'],
            'statut_paie' => 'Payé',
        ]);

        // 🔹 QR Code
        $contenuQR = "Réservation {$reservation->id_reserv}\n"
            ."Compagnie : {$nomCompagnie}\n"
            ."Place : {$numeroPlaceStr}\n"
            ."Montant : {$data['prix']} XOF";

        $builder = new Builder(
            writer: new PngWriter(),
            data: $contenuQR,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        $result = $builder->build();
        $qrCodeBinary = $result->getString();

        $nomFichier = "reservation_{$reservation->id_reserv}.png";
        $cheminDossier = public_path('bootstrap/img/png');

        if (!file_exists($cheminDossier)) {
            mkdir($cheminDossier, 0755, true);
        }

        $cheminFichier = $cheminDossier . DIRECTORY_SEPARATOR . $nomFichier;
        file_put_contents($cheminFichier, $qrCodeBinary);

        $reservation->qr_code = $nomFichier;
        $reservation->save();

        // 🔹 Notification
        M_Notification::create([
            'titre' => 'Nouvelle réservation',
            'contenu' => "Réservation de {$passager->nom_pass} {$passager->prenom_pass}.\n"
                        ."Trajet : {$horaire->trajet->depart_trajet} → {$horaire->trajet->arrive_trajet}\n"
                        ."Heure : {$horaire->heure}\n"
                        ."Place : {$numeroPlaceStr}\n"
                        ."Billet : {$data['billet']}",
        ]);

        // --- 1. Calcul des points ---
// --- 1. Calcul des points ---
$pointsGagnes = floor($data['prix'] / 1000); // 1 point pour 1000 FCFA
$typePoint     = 'Gain';
$datePoint     = now()->toDateString();
$id_util       = session()->get('id_util');
$id_reserv     = $reservation->id_reserv;


// Vérifier qu’on a bien un utilisateur et une réservation
if (!$id_util || !$id_reserv) {
    return response()->json([
        'success' => false,
        'message' => "Impossible d'ajouter les points : utilisateur ou réservation manquant."
    ], 422);
}

// --- 2. Insertion dans la table points ---
$point = M_Point::create([
    'id_util'     => $id_util,
    'id_reserv'   => $id_reserv,
    'type'        => $typePoint,
    'point'       => max(0, $pointsGagnes),
    'date_point'  => $datePoint,
]);

// --- 3. Mise à jour du total des points de l’utilisateur ---
// si ta table utilisateurs a bien une colonne points_total
$utilisateur = M_Utilisateur::find($id_util);

if ($utilisateur) {
    // Ajoute les points gagnés au total
    $utilisateur->points_total = ($utilisateur->points_total ?? 0) + $pointsGagnes;
    $utilisateur->save();
}

// --- 4. Vérifier seuil et créer notification ---
$totalPoints = $utilisateur->points_total ?? 0;

if ($totalPoints >= 10000) {
    M_Notification::create([
        'titre'   => "🎁 Félicitations !",
        'contenu' => "Vous avez atteint 10 000 points de fidélité 🎉. Vous bénéficiez d'une réduction de 10 % sur votre prochaine réservation ou d’un gadget offert !",
        'est_lue' => false,
    ]);
}


        return response()->json([
            'message' => 'Réservation enregistrée avec succès',
            'id_reserv' => $reservation->id_reserv,  // <- essentiel
            'numero_place' => $numeroPlaceStr,
            'num_facture' => $facture->num_fact,
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['message' => $e->getMessage()], 500);
    }
}




    /**
     * 📌 Méthode interne : logique de disponibilité
     */
    private function checkDisponibiliteInterne($idHor, $dateReserv, $heure)
    {
        $date = Carbon::parse($dateReserv)->startOfDay();
        if ($date->lt(Carbon::today())) {
            throw new \Exception('La date sélectionnée est déjà passée.');
        }

        $dateHeure = Carbon::createFromFormat(
            'Y-m-d H:i',
            "{$dateReserv} " . substr($heure, 0, 5)
        );
        if ($dateHeure->isPast()) {
            throw new \Exception("L'heure sélectionnée est déjà passée.");
        }

        $horaire = M_Horaire::with('bus')->findOrFail($idHor);
        $limite = $horaire->bus->limite;

        $nb = M_Reservation::where('id_hor', $idHor)
            ->where('date_reserv', $dateReserv)
            ->count();

        if ($nb >= $limite) {
            throw new \Exception('Toutes les places sont déjà réservées.');
        }

        return [$horaire, $limite, $nb];
    }


public function date(Request $request)
{
    try {
        $idHor = $request->id_hor;
        $dateReserv = $request->date_reserv;
        $heure = $request->heure;

        $date = Carbon::parse($dateReserv)->startOfDay();
        if ($date->lt(Carbon::today())) {
            throw new \Exception('La date sélectionnée est déjà passée.');
        }

        $dateHeure = Carbon::createFromFormat(
            'Y-m-d H:i',
            "{$dateReserv} " . substr($heure, 0, 5)
        );

        if ($dateHeure->isPast()) {
            throw new \Exception("L'heure sélectionnée est déjà passée.");
        }

        $horaire = M_Horaire::with('bus')->findOrFail($idHor);
        $limite = $horaire->bus->limite;

        $nb = M_Reservation::where('id_hor', $idHor)
            ->where('date_reserv', $dateReserv)
            ->count();

        if ($nb >= $limite) {
            throw new \Exception('Toutes les places sont déjà réservées.');
        }

        return response()->json([
            'disponible' => true,
            'places_restantes' => $limite - $nb,
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'disponible' => false,
            'message' => $e->getMessage(),
        ], 422);
    }
}

public function reservationconnete()  {
$reservations = M_Reservation::with([
    'utilisateur',
    'horaire.bus.compagnie',
    'horaire.trajet',
    'horaire.horlocs.localite',
    'passager',
    'paiement',
    'local','facture'
])
->where('id_util', session()->get('id_util'))
->get();

return response()->json($reservations);

    return response()->json($reservations);
}



public function reservationclients(Request $request)
{
    /** 1. Validation */
    $validated = $request->validate([
        'trajet_id'     => 'required|exists:trajets,id_trajet',
        'localite_id'   => 'required|exists:localites,id_loc',
        'compagnie_id'  => 'required|exists:compagnies,id_comp',
        'horaire_id'    => 'required|exists:horaires,id_hor',
        'date_depart'   => 'required|date',
        'type_billet'   => 'required|string',
        'prix'          => 'required|numeric|min:0',

        // on attend un tableau passager
        'passager'      => 'required|array',
        'passager.type' => 'required|in:moi,autre',
        'passager.nom'    => 'required_if:passager.type,autre|string',
        'passager.prenom' => 'required_if:passager.type,autre|string',
        'passager.tel'    => 'nullable|string',
  
  

        // paiement
        'paiement'        => 'required|array',
        'paiement.mode'   => 'required|string',
        'paiement.numero' => 'required|string',
        'paiement.code_otp' => 'required|string',
    ]);


    /** 2. Charger horaire */
    $horaire = M_Horaire::with('bus.compagnie', 'trajet')
        ->findOrFail($validated['horaire_id']);

    /** 3. Vérifier disponibilité */
    try {
        $this->checkDisponibiliteInterne(
            $validated['horaire_id'],
            $validated['date_depart'],
            $horaire->heure
        );
    } catch (\Exception $e) {
        return response()->json(['message' => $e->getMessage()], 422);
    }

    /** 4. Compagnie */
    $compagnie = $horaire->bus->compagnie;
    $nomCompagnie = $compagnie->nom_comp;

    /** 5. Facture */
    $annee = Carbon::now()->year;
    $dernierCpt = M_Facture::where('id_comp', $compagnie->id_comp)
        ->where('annee', $annee)
        ->max('cpt') ?? 0;

    $numFact = sprintf(
        'TE/%s%04d/%d',
        strtoupper(substr($nomCompagnie, 0, 4)),
        $dernierCpt + 1,
        $annee
    );

    $facture = M_Facture::create([
        'id_comp'   => $compagnie->id_comp,
        'cpt'       => $dernierCpt + 1,
        'annee'     => $annee,
        'num_fact'  => $numFact,
    ]);

    /** 6. Numéro de place */
    $limite = $horaire->bus->limite;
    $placesPrises = M_Reservation::where('id_hor', $horaire->id_hor)
        ->where('date_reserv', $validated['date_depart'])
        ->pluck('numero_place')
        ->map(fn($n) => (int) $n)
        ->toArray();

    $numeroPlace = collect(range(1, $limite))
        ->first(fn($i) => !in_array($i, $placesPrises));

    if (!$numeroPlace) {
        return response()->json(['message' => 'Aucune place disponible'], 422);
    }
    $numeroPlace = str_pad($numeroPlace, 2, '0', STR_PAD_LEFT);

    /** 7. Passager */
    if ($validated['passager']['type'] === 'autre') {
        $passager = M_Passager::create([
            'type'          => 'autres',
            'nom_pass'      => $validated['passager']['nom'],
            'prenom_pass'   => $validated['passager']['prenom'],
            'telephone_pass'=> $validated['passager']['tel'] ?? '',
        ]);
    } else {
        $user = M_Utilisateur::find(session()->get('id_util'));
        $passager = M_Passager::create([
            'type'          => 'moi-meme',
            'nom_pass'      => $user->nom_util ?? 'Utilisateur',
            'prenom_pass'   => $user->prenom_util ?? '',
            'telephone_pass'=> $user->tel_util ?? '',
        ]);
    }

    /** 8. Réservation */
    $reservation = M_Reservation::create([
        'id_trajet'    => $validated['trajet_id'],
        'id_loc'       => $validated['localite_id'],
        'id_comp'      => $validated['compagnie_id'],
        'id_hor'       => $validated['horaire_id'],
        'id_pas'       => $passager->id_pas,
        'id_util'      => session()->get('id_util'),
        'date_reserv'  => $validated['date_depart'],
        'billet'       => $validated['type_billet'],
        'numero_place' => $numeroPlace,
        'statut'       => 'En attente',
        'id_fact'      => $facture->id_fact,
    ]);

    /** 9. Paiement */
    $paiement = M_Paiement::create([
        'id_reserv'    => $reservation->id_reserv,
        'montant_paie' => $validated['prix'],
        'date_paie'     => now()->toDateString(),
        'mode_paie'    => $validated['paiement']['mode'],
        'num_paie'     => $validated['paiement']['numero'],
        'code_paie'    => $validated['paiement']['code_otp'],
        'statut_paie'  => 'Payé',
    ]);

    /** 10. Génération du QR code */
    try {
        $formattedMontant = number_format($paiement->montant_paie, 0, ',', ' ') . ' XOF';
        $dateFr = Carbon::parse($paiement->date_paie)
            ->locale('fr_FR')->isoFormat('D/MM/YYYY');

        $passagerInfo = "Nom: {$passager->nom_pass}\nPrénom: {$passager->prenom_pass}\nTéléphone: {$passager->telephone_pass}";

        $contenuQR = "Numéro de réservation : {$numFact}\n" .
                     "Réservation : {$reservation->id_reserv}\n" .
                     "Compagnie : {$nomCompagnie}\n" .
                     "Place n° : {$numeroPlace}\n" .
                     "Statut : {$reservation->statut}\n" .
                     "Montant : {$formattedMontant}\n" .
                     "Mode de paiement : {$paiement->mode_paie}\n" .
                     "Numéro paiement : {$paiement->num_paie}\n" .
                     "Date : {$dateFr}\n" .
                     $passagerInfo;

        $builder = new Builder(
            writer: new PngWriter(),
            data: $contenuQR,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        $result = $builder->build();
        $qrCodeBinary = $result->getString();

        $nomFichier = "reservation_{$reservation->id_reserv}.png";
        $cheminDossier = public_path('bootstrap/img/png');

        if (!file_exists($cheminDossier)) {
            mkdir($cheminDossier, 0755, true);
        }

        $cheminFichier = $cheminDossier . DIRECTORY_SEPARATOR . $nomFichier;
        file_put_contents($cheminFichier, $qrCodeBinary);

        $reservation->qr_code = $nomFichier;
        $reservation->save();

    } catch (\Exception $e) {
        \Log::error("Erreur QR Code pour la réservation {$reservation->id_reserv} : " . $e->getMessage());
    }

    /** 11. Notification */
    M_Notification::create([
        'titre' => 'Nouvelle réservation',
        'contenu' => "Réservation de {$passager->nom_pass} {$passager->prenom_pass} - Trajet {$horaire->trajet->depart_trajet} → {$horaire->trajet->arrive_trajet}. Place n°{$numeroPlace}.",
    ]);

// --- 1. Calcul des points ---
$pointsGagnes = floor($validated['prix'] / 1000); // 1 point pour 1000 FCFA
$typePoint     = 'Gain';
$datePoint     = now()->toDateString(); // format Y‑m‑d
$id_util       = session()->get('id_util');
$id_reserv     = $reservation->id_reserv;

// Vérifier qu’on a bien un utilisateur et une réservation
if (!$id_util || !$id_reserv) {
    return response()->json([
        'success' => false,
        'message' => "Impossible d'ajouter les points : utilisateur ou réservation manquant."
    ], 422);
}

// --- 2. Insertion dans la table points ---
$point = M_Point::create([
    'id_util'     => $id_util,
    'id_reserv'   => $id_reserv,
    'type'        => $typePoint,
    'point'       => max(0, $pointsGagnes),
    'date_point'  => $datePoint,
]);

// --- 3. Mise à jour du total des points de l’utilisateur ---
// si ta table utilisateurs a bien une colonne points_total
$utilisateur = M_Utilisateur::find($id_util);

if ($utilisateur) {
    // Ajoute les points gagnés au total
    $utilisateur->points_total = ($utilisateur->points_total ?? 0) + $pointsGagnes;
    $utilisateur->save();
}

// --- 4. Vérifier seuil et créer notification ---
$totalPoints = $utilisateur->points_total ?? 0;

if ($totalPoints >= 10000) {
    M_Notification::create([
        'titre'   => "🎁 Félicitations !",
        'contenu' => "Vous avez atteint 10 000 points de fidélité 🎉. Vous bénéficiez d'une réduction de 10 % sur votre prochaine réservation ou d’un gadget offert !",
        'est_lue' => false,
    ]);
}


    return response()->json([
        'message'      => 'Réservation enregistrée avec succès',
        'id_reserv'    => $reservation->id_reserv,
        'numero_place' => $numeroPlace,
        'num_facture'  => $numFact,
    ], 201);
}



    public function totalutilisateur()  {
       return response()->json(M_Utilisateur::count()); 
    }


    public function compagniesParTrajetLocalite($id_trajet, $id_loc)
    {
        $compagnies = DB::table('horaires as h')
            ->join('bus as b', 'b.id_bus', '=', 'h.id_bus')
            ->join('compagnies as c', 'c.id_comp', '=', 'b.id_comp')
            ->join('horloc as hl', 'hl.id_hor', '=', 'h.id_hor')
            ->where('h.id_trajet', $id_trajet)
            ->where('hl.id_loc', $id_loc)
            ->select('c.id_comp', 'c.nom_comp')
            ->distinct()
            ->get();

        return response()->json($compagnies);
    }


    public function listerimprescomp($id)  {
        $reservation =M_Reservation::with([
        'passager',
        'horaire.trajet',
        'horaire.bus.compagnie.gares',
        'local',
        'paiement',
        'facture'
    ])->findOrFail($id);

    return response()->json($reservation);
    }

    public function lister($id)  {
         $reservation =M_Reservation::with([
        'passager',
        'horaire.trajet',
        'horaire.bus.compagnie.gares',
        'local',
        'paiement',
        'facture'
    ])->findOrFail($id);

    return response()->json($reservation);
    }


    public function getLocalitesByTrajet($id_trajet)
    {
        // Option SQL avec les jointures
        $localites = DB::table('horloc as hl')
            ->join('horaires as h', 'hl.id_hor', '=', 'h.id_hor')
            ->join('localites as l', 'hl.id_loc', '=', 'l.id_loc')
            ->where('h.id_trajet', $id_trajet)
            ->select(
                'l.id_loc',
                'l.nom_loc',
                'hl.distance as distance',
                'hl.prix_aller',
                'hl.prix_aller_retour'
            )
            ->get();

        // Retourner en JSON
        return response()->json($localites);
    }

    public function individuele($id)  {
        $reservation =M_Reservation::with([
        'passager',
        'horaire.trajet',
        'horaire.bus.compagnie.gares',
        'local',
        'paiement',
        'facture'
    ])->findOrFail($id);

    return response()->json($reservation);
    }


    // public function obtenirLocalites()  {
    //     $localites = DB::table('localites')
    //         ->select('id_loc', 'nom_loc')
    //         ->orderBy('nom_loc')
    //         ->get();

    //     return response()->json($localites);
    // }


    public function obtenirCompagnies(Request $request)  {
       $nomLoc = $request->query('depart'); // le nom de la localité de départ

       

        if (!$nomLoc) {
            return response()->json([]);
        }

          // 1️⃣ Récupérer les horloc correspondant à cette localité
        $horlocIds = M_Hor_loc::whereHas('localite', function ($q) use ($nomLoc) {
            $q->where('nom_loc', $nomLoc);
        })->pluck('id_hor_loc');

        if ($horlocIds->isEmpty()) {
            return response()->json([]);
        }

        // 2️⃣ Récupérer les horaires liés
        $horaireIds = M_Hor_loc::whereIn('id_hor_loc', $horlocIds)->pluck('id_hor');

        // 3️⃣ Récupérer les bus correspondant à ces horaires
        $busIds = M_Horaire::whereIn('id_hor', $horaireIds)->pluck('id_bus');

        if ($busIds->isEmpty()) {
            return response()->json([]);
        }

        // 4️⃣ Récupérer les compagnies des bus
        $compagnies = M_Bus::whereIn('id_bus', $busIds)
            ->with('compagnie') // Relation Bus -> Compagnie
            ->get()
            ->pluck('compagnie')
            ->unique('id_comp')
            ->values();

        return response()->json($compagnies);
      
    }


    public function obtenirhoraire(Request $request)  {
        $trajetId = $request->query('trajet');
        $compId = $request->query('compagnie');

        if (!$trajetId || !$compId) {
            return response()->json([]);
        }

        // Récupérer les bus de la compagnie sur le trajet
        $busIds = M_Bus::where('id_comp', $compId)->pluck('id_bus');

        $horaireIds = M_Horaire::whereIn('id_bus', $busIds)
                    ->where('id_trajet', $trajetId)
                    ->get();

        return response()->json($horaireIds);
    }

// public function obtenirhoraire(Request $request)
// {
//     $trajetId = $request->query('trajet');
//     $compId   = $request->query('compagnie');
//     $locId    = $request->query('localite'); // 🔥 important

//     if (!$trajetId || !$compId || !$locId) {
//         return response()->json([]);
//     }

//     $busIds = M_Bus::where('id_comp', $compId)->pluck('id_bus');

//     $horaires = M_Horaire::join('horloc', 'horaires.id_hor', '=', 'horloc.id_hor')
//         ->whereIn('horaires.id_bus', $busIds)
//         ->where('horaires.id_trajet', $trajetId)
//         ->where('horloc.id_loc', $locId) // ✅ filtre clé
//         ->select(
//             'horaires.id_hor',
//             'horaires.heure',
//             'horloc.prix_aller',
//             'horloc.prix_aller_retour'
//         )
//         ->get();

//     return response()->json($horaires);
// }



public function getPrix(Request $request)
{
    return M_Hor_loc::where('id_hor', $request->id_hor)
        ->where('id_loc', $request->id_loc)
        ->first();
}


public function store(Request $request)  {
   $data = $request->validate([
    'id_trajet'      => 'required|exists:trajets,id_trajet',
    'id_loc'         => 'required|exists:localites,id_loc',
    'id_comp'        => 'required|exists:compagnies,id_comp',
    'id_hor'         => 'required|exists:horaires,id_hor',
    'type_billet'    => 'required|in:aller,aller_retour',
    'prix'           => 'required|numeric',
    'date_voyage'    => 'required|date',
    'type_passager'  => 'required|in:moi,autre',
    'nom'            => 'nullable|required_if:type_passager,autre|string|max:255',
    'prenom'         => 'nullable|required_if:type_passager,autre|string|max:255',
   'tel' => 'nullable|required_if:type_passager,autre|string|max:20',
    'heure'          => 'required|string',
    'mode_paiement'  => 'required|string',
    'numero_transfert'=> 'nullable|string|max:20',
    'code_otp'       => 'nullable|string|max:10',
]);

    try {
        // 🔹 Horaire et compagnie
        $horaire = M_Horaire::with(['bus.compagnie', 'trajet'])->findOrFail($data['id_hor']);
        $compagnie = $horaire->bus->compagnie;
        $nomCompagnie = $compagnie->nom_comp;

        // 🔹 Facture
        $annee = now()->year;
        $cpt = M_Facture::where('id_comp', $compagnie->id_comp)
            ->where('annee', $annee)->max('cpt') ?? 0;

        $facture = M_Facture::create([
            'id_comp' => $compagnie->id_comp,
            'cpt' => $cpt + 1,
            'annee' => $annee,
            'num_fact' => sprintf(
                'TE/%s%04d/%d',
                strtoupper(substr($nomCompagnie, 0, 4)),
                $cpt + 1,
                $annee
            ),
        ]);

        // 🔹 Passager
        if ($data['type_passager'] === 'autre') {
            $passager = M_Passager::create([
                'type' => 'autres',
                'nom_pass' => $data['nom'],
                'prenom_pass' => $data['prenom'],
                'telephone_pass' => $data['tel'] ?? '',
            ]);
        } else {
            $user = M_Utilisateur::findOrFail(session()->get('id_util'));
            $passager = M_Passager::create([
                'type' => 'moi-meme',
                'nom_pass' => $user->nom_util,
                'prenom_pass' => $user->prenom_util,
                'telephone_pass' => $user->tel_util ?? '',
            ]);
        }

        // 🔹 Numéro de place
        $limite = $horaire->bus->limite;
        $places = M_Reservation::where('id_hor', $horaire->id_hor)
            ->where('date_reserv', $data['date_voyage'])
            ->pluck('numero_place')->toArray();

        $numeroPlace = collect(range(1, $limite))
            ->first(fn($n) => !in_array(str_pad($n, 2, '0', STR_PAD_LEFT), $places));

        if (!$numeroPlace) {
            throw new \Exception('Aucune place disponible');
        }

        $numeroPlaceStr = str_pad($numeroPlace, 2, '0', STR_PAD_LEFT);

        // 🔹 Réservation
        $reservation = M_Reservation::create([
            'id_hor' => $horaire->id_hor,
            'id_util' => session()->get('id_util'),
            'id_pas' => $passager->id_pas,
            'id_fact' => $facture->id_fact,
            'id_loc' => $data['id_loc'],
            'date_reserv' => $data['date_voyage'],
            'numero_place' => $numeroPlaceStr,
            'billet' => $data['type_billet'],
            'statut' => 'En attente',
        ]);

        // 🔹 Paiement
        $paiement = M_Paiement::create([
            'id_reserv' => $reservation->id_reserv,
            'montant_paie' => $data['prix'],
            'date_paie'  => now()->toDateString(),
            'mode_paie' => $data['mode_paiement'],
            'num_paie' => $data['numero_transfert'],
            'code_paie' => $data['code_otp'],
            'statut_paie' => 'Payé',
        ]);

        // 🔹 QR Code
        $contenuQR = "Réservation {$reservation->id_reserv}\n"
            ."Compagnie : {$nomCompagnie}\n"
            ."Place : {$numeroPlaceStr}\n"
            ."Montant : {$data['prix']} XOF";

        $builder = new Builder(
            writer: new PngWriter(),
            data: $contenuQR,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        $result = $builder->build();
        $qrCodeBinary = $result->getString();

        $nomFichier = "reservation_{$reservation->id_reserv}.png";
        $cheminDossier = public_path('bootstrap/img/png');

        if (!file_exists($cheminDossier)) {
            mkdir($cheminDossier, 0755, true);
        }

        $cheminFichier = $cheminDossier . DIRECTORY_SEPARATOR . $nomFichier;
        file_put_contents($cheminFichier, $qrCodeBinary);

        $reservation->qr_code = $nomFichier;
        $reservation->save();

        // 🔹 Notification
        M_Notification::create([
            'titre' => 'Nouvelle réservation',
            'contenu' => "Réservation de {$passager->nom_pass} {$passager->prenom_pass}.\n"
                        ."Trajet : {$horaire->trajet->depart_trajet} → {$horaire->trajet->arrive_trajet}\n"
                        ."Heure : {$horaire->heure}\n"
                        ."Place : {$numeroPlaceStr}\n"
                        ."Billet : {$data['type_billet']}",
        ]);

        // --- 1. Calcul des points ---
$pointsGagnes = floor($data['prix'] / 1000); // 1 point pour 1000 FCFA
$typePoint     = 'Gain';
$datePoint     = now()->toDateString(); // format Y‑m‑d
$id_util       = session()->get('id_util');
$id_reserv     = $reservation->id_reserv;

// Vérifier qu’on a bien un utilisateur et une réservation
if (!$id_util || !$id_reserv) {
    return response()->json([
        'success' => false,
        'message' => "Impossible d'ajouter les points : utilisateur ou réservation manquant."
    ], 422);
}

// --- 2. Insertion dans la table points ---
$point = M_Point::create([
    'id_util'     => $id_util,
    'id_reserv'   => $id_reserv,
    'type'        => $typePoint,
    'point'       => max(0, $pointsGagnes),
    'date_point'  => $datePoint,
]);

// --- 3. Mise à jour du total des points de l’utilisateur ---
// si ta table utilisateurs a bien une colonne points_total
$utilisateur = M_Utilisateur::find($id_util);

if ($utilisateur) {
    // Ajoute les points gagnés au total
    $utilisateur->points_total = ($utilisateur->points_total ?? 0) + $pointsGagnes;
    $utilisateur->save();
}

// --- 4. Vérifier seuil et créer notification ---
$totalPoints = $utilisateur->points_total ?? 0;

if ($totalPoints >= 10000) {
    M_Notification::create([
        'titre'   => "🎁 Félicitations !",
        'contenu' => "Vous avez atteint 10 000 points de fidélité 🎉. Vous bénéficiez d'une réduction de 10 % sur votre prochaine réservation ou d’un gadget offert !",
        'est_lue' => false,
    ]);
}


        return response()->json([
            'message' => 'Réservation enregistrée avec succès',
            'id_reserv' => $reservation->id_reserv,  // <- essentiel
            'numero_place' => $numeroPlaceStr,
            'num_facture' => $facture->num_fact,
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['message' => $e->getMessage()], 500);
    }
}


public function impritrajet($id)  {
      $reservation =M_Reservation::with([
        'passager',
        'horaire.trajet',
        'horaire.bus.compagnie.gares',
        'local',
        'paiement',
        'facture'
    ])->findOrFail($id);

    return response()->json($reservation);
}


public function heuresParLocalite(Request $request)
{
    $request->validate([
        'id_loc'    => 'required|integer',
        'id_comp'   => 'required|integer',
        'id_trajet' => 'required|integer',
    ]);

    $heures = DB::table('horloc')
        ->join('horaires', 'horloc.id_hor', '=', 'horaires.id_hor')
        ->join('bus', 'horaires.id_bus', '=', 'bus.id_bus')
        ->where('horloc.id_loc', $request->id_loc)
        ->where('bus.id_comp', $request->id_comp)
        ->where('horaires.id_trajet', $request->id_trajet)
        ->select(
            'horaires.id_hor',
            'horaires.heure',
            'horloc.prix_aller',
            'horloc.prix_aller_retour'
        )
        ->orderBy('horaires.heure')
        ->get();

    return response()->json($heures);
}


public function datetrajet(Request $request)
{
    try {
        $idHor = $request->id_hor;
        $dateReserv = $request->date_reserv;
        $heure = $request->heure;

        $date = Carbon::parse($dateReserv)->startOfDay();
        if ($date->lt(Carbon::today())) {
            throw new \Exception('La date sélectionnée est déjà passée.');
        }

        $dateHeure = Carbon::createFromFormat(
            'Y-m-d H:i',
            "{$dateReserv} " . substr($heure, 0, 5)
        );

        if ($dateHeure->isPast()) {
            throw new \Exception("L'heure sélectionnée est déjà passée.");
        }

        $horaire = M_Horaire::with('bus')->findOrFail($idHor);
        $limite = $horaire->bus->limite;

        $nb = M_Reservation::where('id_hor', $idHor)
            ->where('date_reserv', $dateReserv)
            ->count();

        if ($nb >= $limite) {
            throw new \Exception('Toutes les places sont déjà réservées.');
        }

        return response()->json([
            'disponible' => true,
            'places_restantes' => $limite - $nb,
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'disponible' => false,
            'message' => $e->getMessage(),
        ], 422);
    }
}


}
