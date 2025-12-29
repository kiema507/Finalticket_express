<?php

namespace App\Http\Controllers\Admin;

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
use Carbon\Carbon;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use App\Models\M_Notification;
use Illuminate\Support\Facades\DB;

class C_Reservation extends Controller
{
    protected $notif;

    public function __construct()  {
       $this->bus   = new M_Bus();
       $this->hor   = new M_Horaire();
       $this->tra   = new M_Trajet();
       $this->reser = new M_Reservation();
       $this->pass  = new M_Passager();
       $this->paie  = new M_Paiement();
       $this->fact  = new M_Facture();
       $this->util  = new M_Utilisateur();
       $this->notif = new M_Notification;
    }
    public function index() {

     $reservations = $this->reser::with(['horaire','horaire.bus.compagnie.gares','horaire.trajet', 'local','facture','paiement','passager'])->get();
     return response()->json($reservations);
    }

    private function checkDisponibilite($idHor, $date)
    {
        // Ici, tu récupères l'horaire et les infos dont tu as besoin
        $horaire = $this->hor::with('bus.compagnie')->findOrFail($idHor);
        $limite = $horaire->bus->limite;

        $nbReservations = $this->reser::where('id_hor', $idHor)
            ->where('date_reserv', $date)
            ->count();

        return [$horaire, $limite, $nbReservations];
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


public function enregistrer(Request $request)
{
//   dd($request->all());
    // Validation globale de tous les champs
    $validated = $request->validate([
        'id_hor' => 'required|exists:horaires,id_hor',
        'date_depart' => 'required|date',
        'passenger_type' => 'required|in:child,Moi meme',
        'children' => 'nullable|string|max:255',
        'prenom' => 'nullable|string|max:255',
        'tel' => 'nullable|string|max:20',
        'prix' => 'required|numeric|min:0',
    ]);

    $idHor = trim($validated['id_hor']);
    $dateReservation = trim($validated['date_depart']);

    // Vérifier disponibilité
    [$horaire, $limite, $nbReservations] = $this->checkDisponibilite($idHor, $dateReservation);
    $nomCompagnie = $horaire->bus->compagnie->nom_comp;
    $idCompagnie =  $horaire->bus->compagnie->id_comp;

    if ($nbReservations >= $limite) {
        return response()->json([
            'errors' => [
                'date_depart' => [
                    "La limite de places est atteinte pour la date {$dateReservation} avec la compagnie {$nomCompagnie}."
                ]
            ]
        ], 422);
    }

    $annee = now()->year;
    // Compter le dernier compteur
    $dernierCpt = $this->fact::where('id_comp', $idCompagnie)
    ->where('annee', $annee)
        ->max('cpt');
    $nouveauCpt = $dernierCpt ? $dernierCpt + 1 : 1;
    // Générer le numéro de facture
    $numFact = sprintf('TE/%s%04d/%d', strtoupper(substr($nomCompagnie, 0, 4)), $nouveauCpt, $annee);
    // Créer et sauvegarder la facture
    $facture =$this->fact::create([
        'id_comp' => $idCompagnie,
        'cpt' => $nouveauCpt,
        'annee' => $annee,
        'num_fact' => $numFact,
    ]);


    $placesPrises = $this->reser::where('id_hor', $idHor)
        ->where('date_reserv', $dateReservation)
        ->pluck('numero_place')
        ->map(fn($n) => (int)$n)
        ->toArray();

    $numeroPlace = collect(range(1, $limite))
        ->first(fn($i) => !in_array($i, $placesPrises));

    if (!$numeroPlace) {
        return response()->json([
            'message' => 'Aucune place disponible.'
        ], 422);
    }

    $numeroPlace = str_pad($numeroPlace, 2, '0', STR_PAD_LEFT);

// Création du passager
if ($validated['passenger_type'] === 'child') {
    // Passager enfant : on prend les champs du formulaire
    $passager = $this->pass::create([
        'type' => 'child',
        'nom_pass' => trim($validated['children']),
        'prenom_pass' => trim($validated['prenom']),
        'telephone_pass' => trim($validated['tel']),
    ]);
} else {
    // Passager adulte : on prend les infos de l'utilisateur connecté
    $id_util = session('id_util');
    $utilisateur=$this->util::find($id_util);

    $passager = $this->pass::create([
        'type' => 'Moi-même',
        'nom_pass' => trim($utilisateur['nom_util'] ?? 'Moi-même'),
        'prenom_pass' => trim($utilisateur['prenom_util'] ?? ''),
        'telephone_pass' => trim($utilisateur['tel_util'] ?? ''),
    ]);
}


$reservation = $this->reser::create([
    'id_hor' => $idHor,
    'id_util' =>session()->get('id_util'),
    'numero_place' => $numeroPlace,
    'statut' => 'En attente',
    'date_reserv' => $dateReservation,
    'id_pas' => $passager->id_pas,
    'id_fact'=> $facture->id_fact,
    'id_loc'=>$request->id_loc,
    'billet'=>$request->billet
]);

    // Gestion du numéro et code paiement
    $mode = $request->input('payment_mode');
    $numPaie = match ($mode) {
        'Orange Money' => trim($request->input('orange_phone')),
        'Moov Money'   => trim($request->input('moov_phone')),
        'Sank Pay'     => trim($request->input('sank_id')),
        'Coris Money'  => trim($request->input('coris_phone')),
    };
    $otpPaie = match ($mode) {
        'Orange Money' => trim($request->input('orange_code')),
        'Moov Money'   => trim($request->input('moov_code')),
        'Sank Pay'     => trim($request->input('sank_code')),
        'Coris Money'  => trim($request->input('coris_reference')),
    };

// Création du paiement
$paiement = $this->paie::create([
    'id_reserv' => $reservation->id_reserv,
    'montant_paie' => trim($validated['prix']),
    'date_paie' => now()->toDateString(),
    'mode_paie' => $mode,
    'num_paie' => $numPaie,
    'code_paie' => $otpPaie,
    'statut_paie' => 'Payé',
]);

$formattedMontant = number_format($paiement->montant_paie, 0, ',', ' ') . ' XOF';
$dateFr = Carbon::parse($paiement->date_paie)->locale('fr_FR')->isoFormat('D/MM/YYYY');


// Construire la partie "passager"
if ($reservation->passenger_type === 'child') {
    $passagerInfo =
       "Nom: {$reservation->utilisateur->nom_util}\n"
      . "Prénom: {$reservation->utilisateur->prenom_util}\n"
      . "Téléphone: {$reservation->utilisateur->tel_util}";
} else {
    $passagerInfo =
        "Nom: {$reservation->passager->nom_pass}\n"
      . "Prénom: {$reservation->passager->prenom_pass}\n"
      . "Téléphone: {$reservation->passager->telephone_pass}";
}




try {
    // Contenu du QR code
    $contenuQR = 
        "Numéro de réservation : {$numFact}\n" .
        "Réservation : {$reservation->id_reserv}\n" .
        "Compagnie : {$nomCompagnie}\n" .
        "Numéro de place : {$reservation->numero_place}\n" .
        "Statut : {$reservation->statut}\n" .
        "Montant : {$formattedMontant}\n" .
        "Mode de paiement : {$paiement->mode_paie}\n" .
        "Date : {$dateFr}\n" .
        $passagerInfo;

    // Créer une instance de Builder avec les paramètres
    $builder = new Builder(
        writer: new PngWriter(),
        data: $contenuQR,
        encoding: new Encoding('UTF-8'),
        errorCorrectionLevel: ErrorCorrectionLevel::High,
        size: 300,
        margin: 10
    );

    // Générer le QR code
    $result = $builder->build();

    // Contenu binaire PNG
    $qrCodeBinary = $result->getString();

    // Nom du fichier
    $nomFichier = "reservation_{$reservation->id_reserv}.png";

    // Dossier de destination
    $cheminDossier = public_path('bootstrap/img/png');

    // Créer le dossier s'il n'existe pas
    if (!file_exists($cheminDossier)) {
        mkdir($cheminDossier, 0755, true);
    }

    // Chemin complet
    $cheminFichier = $cheminDossier . DIRECTORY_SEPARATOR . $nomFichier;

    // Enregistrer le fichier
    file_put_contents($cheminFichier, $qrCodeBinary);

    // Enregistrer dans la base de données
    $reservation->qr_code = $nomFichier;
    $reservation->save();

} catch (\Exception $e) {
    \Log::error("Erreur QR Code pour la réservation {$reservation->id_reserv} : " . $e->getMessage());

    return response()->json([
        'message' => "Réservation enregistrée, mais QR Code non généré. Erreur : " . $e->getMessage(),
        'numero_place' => $numeroPlace,
        'compagnie' => $nomCompagnie,
    ], 500);
}

// --- Fin du bloc try-catch ---


$this->notif::create([
    'titre' => 'Nouvelle réservation',
    'contenu' => "Réservation de {$passager->nom_pass} {$passager->prenom_pass} de {$horaire->heure} vers {$horaire->trajet->depart_trajet} à {$horaire->trajet->arrive_trajet}. Place n°{$numeroPlace}.",
]);
     
    return response()->json([
        'message' => "Réservation enregistrée avec succès.",
        'numero_place' => $numeroPlace,
        'compagnie' => $nomCompagnie,
        'num_facture' => $numFact,
        
    ]);
}


public function show($id)
{
    $reservation = $this->reser::with([
        'passager',
        'horaire.trajet',
        'horaire.bus.compagnie.gares',
        'local',
        'paiement',
        'facture'
    ])->findOrFail($id);

    return response()->json($reservation);
}


public function recentes(Request $request)
{
    $reservations = $this->reser::with([
        'horaire',
        'horaire.bus.compagnie.gares',
        'horaire.trajet',
        'local',
        'facture',
        'paiement',
        'passager'
    ])
    ->latest()   // Ordonner par created_at DESC
    ->take(3)    // Limiter à 3
    ->get()
    ->map(function($reservation) {
        $reservation->nom_loc = $reservation->local ? $reservation->local->nom_loc : null;
        return $reservation;
    });

    // dd($reservations->toArray());

    return response()->json($reservations);
}



public function countReservationsToday() {
    $today = Carbon::today();

    $count = $this->reser::whereDate('created_at', $today)->count();

    return response()->json(['count' => $count]);
}


public function statsReservations()
{
    $today   = Carbon::today();
    $yesterday = $today->copy()->subDay();

    $todayCount = $this->reser::whereDate('created_at', $today)->count();
    $yesterdayCount = $this->reser::whereDate('created_at', $yesterday)->count();

    return response()->json([
        'today' => $todayCount,
        'yesterday' => $yesterdayCount
    ]);
}


public function getReservationStats()
{
        try {
            // Aujourd’hui
            $todayStart = Carbon::today();
            $todayEnd = Carbon::today()->endOfDay();

            // Hier
            $yesterdayStart = Carbon::yesterday()->startOfDay();
            $yesterdayEnd = Carbon::yesterday()->endOfDay();

            // Réservations aujourd’hui
            $todayCount = $this->reser::whereBetween('created_at', [$todayStart, $todayEnd])->count();

            // Réservations hier
            $yesterdayCount = $this->reser::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->count();

            return response()->json([
                'today' => $todayCount,
                'yesterday' => $yesterdayCount,
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Erreur récupération stats réservation : ' . $e->getMessage());
            return response()->json(['message' => 'Erreur serveur'], 500);
        }
    }



    public function getPopularTrajets()
{


 $popularTrajets = $this->reser::selectRaw('horaires.id_trajet, COUNT(reservations.id_reserv) as total')
            ->join('horaires', 'reservations.id_hor', '=', 'horaires.id_hor')
            ->groupBy('horaires.id_trajet')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                // Étape 2 : récupération manuelle du trajet (relation Eloquent ne fonctionne pas avec join)
                $trajet = $this->tra::find($item->id_trajet);

                return [
                    'trajet' => $trajet
                        ? $trajet->depart_trajet . ' → ' . $trajet->arrive_trajet
                        : 'Trajet inconnu',
                    'total' => $item->total,
                ];
            });

        return response()->json($popularTrajets);


   
}



public function revenusJour()
{
    // 🔹 Revenu du jour
    $revenuJour = $this->paie::whereDate('date_paie', now())->sum('montant_paie');

    // 🔹 Revenu de la veille
    $revenuHier = $this->paie::whereDate('date_paie', now()->subDay())->sum('montant_paie');

    // 🔹 Calcul du pourcentage de variation
    $variation = 0;
    if ($revenuHier > 0) {
        $variation = (($revenuJour - $revenuHier) / $revenuHier) * 100;
    }

    // 🔹 Objectif journalier (fixe ou venant d’une table)
    $objectif = 2000;

    return response()->json([
        'revenu_jour' => round($revenuJour, 2),
        'revenu_hier' => round($revenuHier, 2),
        'variation' => round($variation, 1),
        'objectif' => $objectif
    ]);
}


public function revenusParMois()
{
    $revenus = $this->paie::selectRaw('MONTH(date_paie) as mois, SUM(montant_paie) as total')
        ->whereYear('date_paie', now()->year)
        ->groupBy(DB::raw('MONTH(date_paie)'))
        ->orderBy(DB::raw('MONTH(date_paie)'))
        ->get();

    $labels = [];
    $totaux = [];

    $moisNoms = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
    ];

    foreach ($revenus as $r) {
        $labels[] = $moisNoms[$r->mois];
        $totaux[] = $r->total;
    }

    return response()->json([
        'labels' => $labels,
        'totaux' => $totaux
    ]);
}

public function nombrepassager() {
 $result = DB::table('trajets as t')
        ->join('horaires as h', 'h.id_trajet', '=', 't.id_trajet')
        ->join('reservations as r', 'r.id_hor', '=', 'h.id_hor')
        ->select(
            't.depart_trajet',
            't.arrive_trajet',
            DB::raw('COUNT(r.id_pas) as nb_passagers')
        )
        ->groupBy('t.depart_trajet', 't.arrive_trajet')
        ->orderByDesc('nb_passagers')
        ->get();

    return response()->json($result);
}


public function aujourdHui()
{
  $now = Carbon::now();

$result = M_Reservation::join('horaires', 'reservations.id_hor', '=', 'horaires.id_hor')
    ->join('bus', 'horaires.id_bus', '=', 'bus.id_bus')
    ->join('horloc', 'horaires.id_hor', '=', 'horloc.id_hor')
    ->join('passagers', 'reservations.id_pas', '=', 'passagers.id_pas')
    ->whereYear('reservations.date_reserv', $now->year)
    ->whereMonth('reservations.date_reserv', $now->month)
    ->select(
        DB::raw('COUNT(reservations.id_reserv) as total_reserves'), // ou COUNT(passagers.id_pas) si un passager par réservation
        DB::raw('SUM(bus.capacite) as total_places'),
        DB::raw('(COUNT(reservations.id_reserv) / SUM(bus.capacite) * 100) as taux_occupation')
    )
    ->first();

$tauxMensuel = round($result->taux_occupation, 1);

return response()->json([
    'total_reserves' => $result->total_reserves,
    'total_places' => $result->total_places,
    'taux' => $tauxMensuel 
]);
}



}
