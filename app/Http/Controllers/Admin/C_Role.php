<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Role;
use App\Models\M_Historique;

class C_Role extends Controller
{
    public function __construct()  {
        $this->role = new M_Role();
        $this->histo = new M_Historique();
    }

    public function index(){
        return response()->json($this->role::orderby('role','ASC')->get());
    }

    public function enregistrer(Request $request)  {

    // 1. Valider la requête : s’assurer que “role” est présent
        $request->validate([
            'role' => 'required|string|max:255',
        ]);

        // 2. Récupérer la valeur du rôle
        $roleValue = $request->input('role');
       

        // 3. Vérifier l’existence
        $verifier = $this->role::where('role', $roleValue)->exists();

        if (!$verifier) {
            // 4. Créer le rôle
            $this->role::create([
                'role' => $roleValue
            ]);

            // 5. Enregistrer dans l’historique
            $this->histo::create([
                'id_util' => session()->get('id_util'),  // idéalement tu récupères l’utilisateur connecté
                'action' => "Enregistrer",
                'operation' => "le rôle " . $roleValue
            ]);

            return response()->json([
                'message' => "Nouvel enregistrement effectué avec succès"
            ], 200);
        } else {
            return response()->json([
                'existe' => "Ce rôle <span class='text-danger'><u><b>" . htmlentities($roleValue) . "</b></u></span> existe déjà"
            ], 200);
        }
    }
}
