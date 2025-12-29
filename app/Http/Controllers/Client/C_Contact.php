<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class C_Contact extends Controller
{
    // public function send(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'message' => 'required|string|max:2000',
    //     ]);

    //     $details = [
    //         'email' => $request->email,
    //         'message' => $request->message,
    //     ];

    //     // Envoi du mail
    //     Mail::to('ticketexpress226@gmail.com')->send(new ContactMail($details));

    //     return response()->json(['success' => true, 'message' => 'Email envoyé avec succès !']);
    // }




public function send(Request $request)
{
    $request->validate([
        'name'    => 'required|string|max:100',
        'phone'   => 'required|string|max:20',
        'email'   => 'required|email',
        'subject' => 'required|string|max:150',
        'message' => 'required|string|max:2000',
    ]);

    try {
        Mail::raw(
            "Nom : {$request->name}\n
Téléphone : {$request->phone}\n
Email : {$request->email}\n
Sujet : {$request->subject}\n
Message : {$request->message}",

            function ($message) use ($request) {
                $message->to('ticketexpress226@gmail.com')
                        ->subject('Message de contact')
                        ->replyTo($request->email);
            }
        );

        return response()->json([
            'success' => true,
            'message' => 'Message envoyé avec succès'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l’envoi du message'
        ], 500);
    }
}

}
