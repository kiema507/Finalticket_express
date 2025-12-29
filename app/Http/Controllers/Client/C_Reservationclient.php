<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Reservation;
use App\Models\M_Historique;
use App\Models\M_Bus;
use App\Models\M_Trajet;
use App\Models\M_Localite;
use App\Models\M_Hor_loc;
use App\Models\M_Passager;
use App\Models\M_Paiement;
use App\Models\M_Facture;
use Carbon\Carbon;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use App\Models\M_Notification;
use App\Models\M_Horaire;
use App\Models\M_Utilisateur;


class C_Reservationclient extends Controller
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
            $this->notif = new M_Notification();
            $this->histo = new M_Historique();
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


    public function donneeclients()  {
        $id_util = session()->get('id_util');

        $reservations = $this->reser::with([
                'horaire',
                'horaire.bus.compagnie.gares',
                'horaire.trajet',
                'local',
                'facture',
                'paiement',
                'passager',
                'utilisateur'
            ])
            ->where('id_util', $id_util) // ✅ Filtrer les réservations par utilisateur connecté
            ->get();

        return response()->json($reservations);

    }

        public function reservationclient(Request $request)
        {
            $data = $request->all();

            $passagerData = $data['passager'] ?? [];
            $paiementData = $data['paiement'] ?? [];

            // ------------------------------
            // Validation principale
            // ------------------------------
            $validated = $request->validate([
                'horaire_id'    => 'required|exists:horaires,id_hor',
                'date_depart'   => 'required|date',
                'prix'          => 'required|numeric|min:0',
                'type_billet'   => 'required|string',
                'localite_id'   => 'required|integer',
            ]);

            $idHor = trim($validated['horaire_id']);
            $dateReservation = trim($validated['date_depart']);
            $id_util = session('id_util');

            // ------------------------------
            // Vérifie la disponibilité
            // ------------------------------
            [$horaire, $limite, $nbReservations] = $this->checkDisponibilite($idHor, $dateReservation);
            $nomCompagnie = $horaire->bus->compagnie->nom_comp;
            $idCompagnie = $horaire->bus->compagnie->id_comp;

            if ($nbReservations >= $limite) {
                return response()->json([
                    'errors' => [
                        'date_depart' => [
                            "La limite de places est atteinte pour la date {$dateReservation} avec la compagnie {$nomCompagnie}."
                        ]
                    ]
                ], 422);
            }

            // ------------------------------
            // Génération du numéro de facture
            // ------------------------------
            $annee = now()->year;
            $dernierCpt = $this->fact::where('id_comp', $idCompagnie)->where('annee', $annee)->max('cpt');
            $nouveauCpt = $dernierCpt ? $dernierCpt + 1 : 1;
            $numFact = sprintf('TE/%s%04d/%d', strtoupper(substr($nomCompagnie, 0, 4)), $nouveauCpt, $annee);

            $facture = $this->fact::create([
                'id_comp' => $idCompagnie,
                'cpt'     => $nouveauCpt,
                'annee'   => $annee,
                'num_fact'=> $numFact,
            ]);

            // ------------------------------
            // Recherche de la première place disponible
            // ------------------------------
            $placesPrises = $this->reser::where('id_hor', $idHor)
                ->where('date_reserv', $dateReservation)
                ->pluck('numero_place')
                ->map(fn($n) => (int)$n)
                ->toArray();

            $numeroPlace = collect(range(1, $limite))->first(fn($i) => !in_array($i, $placesPrises));
            if (!$numeroPlace) {
                return response()->json(['message' => 'Aucune place disponible.'], 422);
            }
            $numeroPlace = str_pad($numeroPlace, 2, '0', STR_PAD_LEFT);

            // ------------------------------
            // Gestion du passager
            // ------------------------------
            if (!empty($passagerData) && ($passagerData['type'] ?? '') === 'autre') {
                $passager = $this->pass::create([
                    'type'           => 'autre',
                    'nom_pass'       => trim($passagerData['nom'] ?? ''),
                    'prenom_pass'    => trim($passagerData['prenom'] ?? ''),
                    'telephone_pass' => trim($passagerData['telephone'] ?? ''),
                ]);
            } else {
                $utilisateur = $this->util::find($id_util);
                $passager = $this->pass::create([
                    'type'           => 'Moi-même',
                    'nom_pass'       => trim($utilisateur->nom_util ?? 'Moi-même'),
                    'prenom_pass'    => trim($utilisateur->prenom_util ?? ''),
                    'telephone_pass' => trim($utilisateur->tel_util ?? ''),
                ]);
            }

            // ------------------------------
            // Création de la réservation
            // ------------------------------
            $reservation = $this->reser::create([
                'id_hor'       => $idHor,
                'date_reserv'  => $dateReservation,
                'prix'         => $validated['prix'],
                'statut'       => 'En attente',
                'id_fact'      => $facture->id_fact,
                'numero_place' => $numeroPlace,
                'id_pas'       => $passager->id_pas,
                'id_util'      => $id_util,
                'id_loc'       => $validated['localite_id'],
                'billet'       => $validated['type_billet']
            ]);

            // ------------------------------
            // Gestion du paiement
            // ------------------------------
        $paiementData = $data['paiement'] ?? [];

        $mode    = $paiementData['mode'] ?? 'Non spécifié';
        $numPaie = $paiementData['num_paie'] ?? 'PAIEMENT-' . time();
        $otpPaie = $paiementData['code_paie'] ?? null;

        $paiement = $this->paie::create([
            'id_reserv'    => $reservation->id_reserv,
            'montant_paie' => trim($validated['prix']),
            'date_paie'    => now()->toDateString(),
            'mode_paie'    => $mode,
            'num_paie'     => $numPaie,
            'code_paie'    => $otpPaie,
            'statut_paie'  => 'Payé',
        ]);


            // ------------------------------
            // Génération du QR code
            // ------------------------------
            $formattedMontant = number_format($paiement->montant_paie, 0, ',', ' ') . ' XOF';
            $dateFr = Carbon::parse($paiement->date_paie)->locale('fr_FR')->isoFormat('D/MM/YYYY');
            $passagerInfo = "Nom: {$passager->nom_pass}\nPrénom: {$passager->prenom_pass}\nTéléphone: {$passager->telephone_pass}";

            try {
                $contenuQR = "Numéro de réservation : {$numFact}\n" .
                            "Réservation : {$reservation->id_reserv}\n" .
                            "Compagnie : {$nomCompagnie}\n" .
                            "Numéro de place : {$reservation->numero_place}\n" .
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
                $cheminDossier = public_path('bootstrap/site/images/png');
                if (!file_exists($cheminDossier)) mkdir($cheminDossier, 0755, true);

                $cheminFichier = $cheminDossier . DIRECTORY_SEPARATOR . $nomFichier;
                file_put_contents($cheminFichier, $qrCodeBinary);

                $reservation->qr_code = $nomFichier;
                $reservation->save();

            } catch (\Exception $e) {
                \Log::error("Erreur QR Code pour la réservation {$reservation->id_reserv} : " . $e->getMessage());
                return response()->json([
                    'message' => "Réservation enregistrée, mais QR Code non généré.",
                    'numero_place' => $numeroPlace,
                    'compagnie' => $nomCompagnie,
                ], 500);
            }

            // ------------------------------
            // Notification
            // ------------------------------
            $this->notif::create([
                'titre' => 'Nouvelle réservation',
                'contenu' => "Réservation de {$passager->nom_pass} {$passager->prenom_pass} de {$horaire->heure} vers {$horaire->trajet->depart_trajet} à {$horaire->trajet->arrive_trajet}. Place n°{$numeroPlace}.",
            ]);

            // ------------------------------
            // Réponse finale
            // ------------------------------
            return response()->json([
                'success' => true,
                'message' => 'Réservation enregistrée avec succès.',
                'data' => [
                    'facture'      => $numFact,
                    'numero_place' => $numeroPlace,
                    'passager'     => $passager,
                    'paiement'     => $paiement,
                ],
            ]);
        }


}
