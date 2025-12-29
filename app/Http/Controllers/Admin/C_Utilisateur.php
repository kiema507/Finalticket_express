<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Utilisateur;
use App\Models\M_Historique;
use App\Models\M_Role;
use Illuminate\Support\Facades\Hash;

class C_Utilisateur extends Controller
{
    public function __construct()  {
        $this->util = new M_Utilisateur();
        $this->histo = new M_Historique();
        $this->role   = new M_Role();
    }

    public function index()  {
        return response()->json($this->util->with('role')->get());
    }

  
    public function activer($id)
    {
        $userSessionId = session()->get('id_util'); // Valeur temporaire (à sécuriser)

        // Récupération de l'utilisateur avec son rôle
        $util = $this->util::with('role')->findOrFail($id);

        // Inversion du statut
        $newStatut = !$util->statut_util;
        $action = $newStatut ? 'Activer' : 'Désactiver';

        // Mise à jour en base
        $util->update(['statut_util' => $newStatut]);

        // Historique
        $this->histo::create([
            'id_util' => $userSessionId,
            'action' => $action,
            'operation' => sprintf(
                "Le compte de l'utilisateur %s %s (%s), rôle %s a été %s.",
                $util->nom_util,
                $util->prenom_util,
                $util->tel_util,
                $util->role->role ?? 'N/A',
                strtolower($action)
            ),
        ]);

        // Préparer message
        $message = $newStatut ? 'Activation réussie' : 'Désactivation réussie';

        // Utilisateurs à jour
        $utilisateurs = $this->util::with('role')
            ->orderBy(
                $this->role::select('role')
                    ->whereColumn('roles.id_role', 'utilisateurs.id_role')
            )
            ->get();

        // Retour avec message
        return response()->json([
            'message' => $message,
            'utilisateurs' => $utilisateurs,
            'status' => $newStatut ? 'success' : 'error', // 👈 ici
        ]);
    }


    public function reinitialiser($id)
    {
        // Récupération de l'utilisateur avec son rôle
        $util = $this->util::with('role')->findOrFail($id);

        // Réinitialisation du mot de passe par défaut (à sécuriser dans .env éventuellement)
        $defaultPassword = '012345'; // Tu peux aussi stocker ça dans une constante ou config
        $util->update([
            'mdp_util' => Hash::make($defaultPassword),
        ]);

        // Historique de l'action
        $this->histo::create([
            'id_util' =>  session()->get('id_util'), // Fallback si non connecté
            'action' => 'Réinitialiser',
            'operation' => sprintf(
                "L'utilisateur %s %s (%s), rôle %s a été réinitialisé.",
                $util->nom_util,
                $util->prenom_util,
                $util->tel_util,
                $util->role->role ?? 'N/A'
            ),
        ]);

        // Chargement de tous les utilisateurs avec tri par rôle
        $utilisateurs = $this->util::with('role')
            ->orderBy(
                $this->role::select('role')
                    ->whereColumn('roles.id_role', 'utilisateurs.id_role')
            )
            ->get();

        // Réponse JSON avec succès
        return response()->json([
            'message' => 'Mot de passe réinitialisé avec succès.',
            'utilisateurs' => $utilisateurs
        ]);
    }


 public function enregistrer(Request $request)
{
    $utilisateur = $this->util::firstOrCreate(
        ['num_cnib' => $request->num_cnib],
        [
            'nom_util'    => $request->nom_util,
            'prenom_util' => $request->prenom_util,
            'tel_util'    => $request->tel_util,
            'email_util'  => $request->email_util,
            'mdp_util'    => Hash::make('012345'),
            'statut_util' => 0,
            'id_role'     => $request->id_role,
            'points_total'=>0
        ]
    );

    // Si l'utilisateur existe déjà
    if (! $utilisateur->wasRecentlyCreated) {
        return response()->json([
            'existe' => "Cet utilisateur existe déjà"
        ]);
    }

    // Récupération du rôle
    $role = $this->role::find($request->id_role)->role;

    // Historique
    $this->histo::create([
        'id_util'   => session()->get('id_util'),
        'action'    => 'Enregistrer',
        'operation' => "L'utilisateur {$request->nom_util} {$request->prenom_util}, tel {$request->tel_util}, rôle {$role}",
    ]);

    return response()->json([
        'message' => "Nouvel enregistrement effectué avec succès"
    ]);
}


    public function histo()
    {
        // Si tu veux récupérer tous les historiques
        $historiques = $this->histo::with('utilisateur')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($historiques);
    }


    
    public function afficher()
    {
        $id_util=session()->get('id_util');
        // Si tu utilises Auth
        $utilisateur = $this->util::with('role')->find($id_util);

        // Retourner seulement les champs choisis
        return response()->json($utilisateur);
    }


    public function totalUsers()
    {
        $count = $this->util::count();
        return response()->json(['count' => $count]);
    }


    public function userStats()
    {
        $currentYear = now()->year;
        $lastYear = $currentYear - 1;

        $currentYearTotal = $this->util::whereYear('created_at', $currentYear)->count();
        $lastYearTotal = $this->util::whereYear('created_at', $lastYear)->count();

        $percent = $lastYearTotal > 0
            ? (($currentYearTotal - $lastYearTotal) / $lastYearTotal) * 100
            : 0;

        return response()->json([
            'this_year' => $currentYearTotal,
            'last_year' => $lastYearTotal,
            'percent' => round($percent, 1)
        ]);
    }




}
