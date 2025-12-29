<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Reservation;
use App\Models\M_Trajet;
use App\Models\M_Utilisateur;

class RechercheController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q', '');

        if (empty($query)) {
            return response()->json([]);
        }

        // Exemple : recherche sur plusieurs modèles
        $reservations = M_Reservation::where('date_reserv', 'like', "%$query%")
            ->orWhereHas('passager', fn($q) => $q->where('nom_pass', 'like', "%$query%"))
            ->with(['passager', 'horaire.trajet'])
            ->get();

        $trajets = M_Trajet::where('depart_trajet', 'like', "%$query%")
            ->orWhere('arrive_trajet', 'like', "%$query%")
            ->get();

        $users = M_Utilisateur::where('nom_util', 'like', "%$query%")
            ->orWhere('email_util', 'like', "%$query%")
            ->get();

        return response()->json([
            'reservations' => $reservations,
            'trajets' => $trajets,
            'utilisateurs' => $users,
        ]);
    }
}
