<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\M_Transaction;


class MoovMoneyController extends Controller
{
    public function transfer(Request $request)
    {
        // 1. Générer un identifiant unique
        $requestId = 'TX-' . now()->format('YmdHis') . '-' . rand(1000, 9999);

        // 2. Créer la transaction AVANT l'appel API
        $transaction = Transaction::create([
            'request_id' => $requestId,
            'phone' => $request->input('phone'), // téléphone dynamique
            'amount' => $request->input('amount'), // montant dynamique
            'status' => 'PENDING',
        ]);

        // 3. Appel API Moov
        $response = Http::withBasicAuth(
                config('services.moov.user'),
                config('services.moov.password')
            )
            ->withHeaders([
                'Content-Type' => 'application/json',
                'command-id' => 'transfer-api-transaction',
            ])
            ->post(config('services.moov.url') . '/apiaccess/EmoneyTransfer', [
                'request-id' => $requestId,
                'destination' => $transaction->phone,
                'amount' => $transaction->amount,
                'remarks' => $request->input('remarks', 'TEST'),
                'extended-data' => new \stdClass(),
            ]);

        // 4. Mise à jour après réponse
        if ($response->successful()) {
            $data = $response->json();

            $transaction->update([
                'transaction_id' => $data['trans-id'] ?? null,
                'moov_status' => $data['status'] ?? null,
                'message' => $data['message'] ?? null,
                'status' => ($data['status'] === '0') ? 'SUCCESS' : 'FAILED',
                'raw_response' => $data,
            ]);

            return response()->json([
                'success' => true,
                'transaction' => $transaction,
            ]);
        }

        // 5. Si erreur HTTP
        $transaction->update([
            'status' => 'FAILED',
            'message' => 'HTTP ERROR ' . $response->status(),
            'raw_response' => $response->body(),
        ]);

        return response()->json([
            'success' => false,
            'error' => $response->body(),
        ], $response->status());
    }

}
