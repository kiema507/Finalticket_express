<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\M_Notification;

class C_Notification extends Controller
{
    public function index()
    {
        $notifications = M_Notification::orderBy('created_at', 'desc')
            ->take(5) // ← Limite les résultats aux 5 derniers
            ->get();

        // return response()->json($notifications);
        return response()->json([
            'count' => M_Notification::where('est_lue', false)->count(),
            'notifications' => $notifications
        ]);
    }

       public function marquerCommeLue($id)
    {
        $notif = M_Notification::find($id);

        if ($notif) {
            $notif->est_lue = true;
            $notif->save();

            return response()->json(['message' => 'Notification marquée comme lue']);
        }

        return response()->json(['message' => 'Notification non trouvée'], 404);
    }
}
