<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\M_Utilisateur;
use App\Models\M_Role;
use App\Models\M_Reset;
use Carbon\Carbon; // N'oublie pas d'importer Carbon
use App\Models\M_Historique;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgotPasswordMail;
use App\Mail\ResetPassword;


class C_Auth extends Controller
{
    public function __construct()  {
        $this->util = new M_Utilisateur();
        $this->role = new M_Role();
        $this->histo = new M_Historique();
    }

    public function authentifier(Request $request){
        // Validation des données reçues
        $request->validate([
            'tel_util' => 'required|string',
            'mdp_util' => 'required|string',
        ]);

        // Recherche de l'utilisateur par téléphone
        $utilisateur = $this->util::where('tel_util', $request->tel_util)->first();

        if (!$utilisateur) {
            return response()->json([
                'existe' => ' Identifiants incorrects.',
            ], 200);
        }

        // Vérification du statut de blocage éventuel
        if ($utilisateur->statut_util == 0) {
            return response()->json([
                'bloc' => 'Votre compte est bloqué. Veuillez contacter le support.',
            ], 200);
        }

        // Vérification du mot de passe
        if (!Hash::check($request->mdp_util, $utilisateur->mdp_util)) {
            return response()->json([
                'existe' => ' Identifiants incorrects.',
            ], 200);
        }

        $dateHeure = Carbon::now()->format('d/m/Y à H:i');
        // Exemple IP
        $ip = $request->ip();

        // ✅ Enregistrer l'historique
        $this->histo::create([
            'id_util' => $utilisateur->id_util,
            'action' => 'Connecter',
            'operation' => "le {$dateHeure} depuis {$ip}",
        ]);



        // Enregistrer id et rôle dans la session
       session()->put('id_util', $utilisateur->id_util);
       session()->put('role', $utilisateur->role->role);
        
        // Tout est bon : on retourne le rôle
        return response()->json($utilisateur->role->role, 200);
    }


    public function deconnexion(Request $request)
    {
            // Récupérer l'utilisateur connecté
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


     public function getUtilisateurConnecte()
    {
        // Récupérer l'ID utilisateur depuis la session
        $id_util = Session::get('id_util');
    

        if (!$id_util) {
            return response()->json([
                'message' => 'Aucun utilisateur connecté.'
            ], 401);
        }

        // Charger l'utilisateur avec son rôle
        $utilisateur = $this->util::with('role')->find($id_util);

        if (!$utilisateur) {
            return response()->json([
                'message' => 'Utilisateur introuvable.'
            ], 404);
        }

        return response()->json([
            'id'     => $utilisateur->id_util,
            'nom'    => $utilisateur->nom_util,
            'prenom' => $utilisateur->prenom_util,
        ]);
    }



    public function modifier(Request $request)
    {
       $id = session()->get('id_util');

    $user = $this->util::find($id);

    if (!$user) {
        return response()->json(['message' => 'Utilisateur non trouvé'], 404);
    }

    $validated = $request->validate([
        'nom_util'      => 'required|string|max:255',
        'prenom_util'   => 'required|string|max:255',
        'num_cnib'      => 'required|string|max:20',
        'tel_util'      => 'required|string|max:20',
        'email_util'    => 'required|email|max:255|unique:utilisateurs,email_util,' . $user->id_util . ',id_util',
        'mdp_util'      => 'nullable|string|min:6',
    ]);

    // Mise à jour
    $user->nom_util    = $validated['nom_util'];
    $user->prenom_util = $validated['prenom_util'];
    $user->num_cnib    = $validated['num_cnib'];
    $user->tel_util    = $validated['tel_util'];
    $user->email_util  = $validated['email_util'];

    if (!empty($validated['mdp_util'])) {
        $user->mdp_util = Hash::make($validated['mdp_util']);
    }

    $user->save();

    // Enregistrement dans l'historique
    $dateHeure = Carbon::now()->format('d/m/Y à H:i');
    $ip = $request->ip();

    $this->histo::create([
        'id_util' => $id,
        'action' => 'Modification du profil',
        'operation' => "le {$dateHeure} depuis {$ip}",
    ]);

    // ⚠️ Détruire la session après modification
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // 🔁 Retourner une réponse spéciale
    return response()->json(['message' => 'Profil mis à jour, veuillez vous reconnecter.', 'logout' => true]);
    }


    
public function envoye(Request $request) {
     $request->validate([
        'email_util' => 'required|email',
    ]);

    $user = $this->util::where('email_util', $request->email_util)->first();

    if ($user) {
        // ✅ Supprimer l'ancien token s'il existe
        M_Reset::where('email', $user->email_util)->delete();

        $token = Str::random(60);

        $reset = new M_Reset();
        $reset->email = $user->email_util;
        $reset->token = $token;
        $reset->expires_at = Carbon::now()->addMinutes(5); // expire dans 5 minutes
        $reset->save();

        Mail::to($user->email_util)->send(new ResetPassword($token));

        return response()->json(['message' => 'Lien envoyé par mail.']);
    }

    return response()->json(['error' => 'Utilisateur non trouvé.'], 404);
}


    public function validertoken(Request $request)  {
        $reset = M_Reset::where('token', $request->token)->first();


        if (!$reset || empty($reset->email)) {
            return response()->json(['error' => 'Token invalide'], 404);
        }

        $util = $this->util::where('email_util', $reset->email)->first();

        if (!$util) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        return response()->json(['message',"$util"]);

    }


  
    public function reinitialiser(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        // Chercher le token
        $reset = M_Reset::where('token', $request->token)->first();

        // Vérification du token
        if (!$reset) {
            return response()->json(['error' => 'Token invalide'], 404);
        }

        // Vérification expiration
        if (Carbon::parse($reset->expires_at)->isPast()) {
            return response()->json(['error' => 'Le token a expiré'], 403);
        }

        // Récupérer l’utilisateur associé
        $util = $this->util::where('email_util', $reset->email)->first(); // Remplace "User" si c’est un autre modèle

        if (!$util) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        // Réinitialisation du mot de passe
        $util->mdp_util = Hash::make($request->password);
        $util->save();

        // Supprimer le token après usage
        $reset->delete();

        return response()->json(['message' => 'Mot de passe réinitialisé avec succès.']);
    }


    public function enregistrer(Request $request)
    {
        try {
            $validated = $request->validate([
                'email_util' => 'required|email|unique:utilisateurs,email_util',
                'num_cnib'   => 'required|string|unique:utilisateurs,num_cnib',
            ]);

            $user = $this->util::create([
                'nom_util'    => $request->nom_util,
                'prenom_util' => $request->prenom_util,
                'tel_util'    => $request->tel_util,
                'email_util'  => $request->email_util,
                'num_cnib'    => $request->num_cnib,
                'mdp_util'=>Hash::make($request->mdp_util),
                'statut_util'  => 1,
                'id_role'      => 2,
                'points_total'=>0
            ]);

            return response()->json(['message' => 'Utilisateur enregistré avec succès'], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Retourner un JSON avec les messages d’erreur de validation
            return response()->json([
                'error'  => true,
                'message'=> "Cet utilisateur"." "."<span class='text-danger'><u>$request->nom_util, $request->prenom_util</u></span>"." "."existe deja",
                'details'=> $e->errors()
            ], 422);
        }
    }


}
