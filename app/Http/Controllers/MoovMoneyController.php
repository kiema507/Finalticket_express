<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\M_Transaction;


class MoovMoneyController extends Controller
{
    /**
     * Test method - USSD Push complet
     */
    public function testMethod(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|string',
                'amount' => 'required|numeric|min:1',
            ]);

            // Générer un identifiant unique
            $requestId = 'USSD-' . now()->format('YmdHis') . '-' . rand(1000, 9999);

            // Créer la transaction
            $transaction = M_Transaction::create([
                'request_id' => $requestId,
                'phone' => $request->input('phone'),
                'amount' => $request->input('amount'),
                'currency' => 'XOF',
                'status' => 'PENDING',
                'type' => 'USSD_PUSH',
            ]);

            // Appel API Moov - USSD Push
            $response = Http::withoutVerifying()
                ->timeout(30)
                ->withBasicAuth(
                    config('services.moov.user'),
                    config('services.moov.password')
                )
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'command-id' => 'ussd-push-api-transaction',
                ])
                ->post(config('services.moov.url') . '/apiaccess/MerchantPayment', [
                    'request-id' => $requestId,
                    'subscriber-msisdn' => $request->input('phone'),
                    'amount' => (float) $request->input('amount'),
                    'remarks' => $request->input('remarks', 'Paiement ticket TicketExpress'),
                    'extended-data' => new \stdClass(),
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                $transaction->update([
                    'transaction_id' => $data['trans-id'] ?? null,
                    'moov_status' => $data['status'] ?? null,
                    'message' => $data['message'] ?? null,
                    'status' => ($data['status'] === '0') ? 'SUCCESS' : (($data['status'] === '100') ? 'PENDING' : 'FAILED'),
                    'raw_response' => $data,
                ]);

                return response()->json([
                    'success' => ($data['status'] === '0' || $data['status'] === '100'),
                    'message' => $data['message'] ?? 'USSD Push envoyé au client',
                    'transaction' => $transaction->fresh(),
                ]);
            }

            $transaction->update([
                'status' => 'FAILED',
                'message' => 'HTTP ERROR ' . $response->status(),
                'raw_response' => $response->body(),
            ]);

            return response()->json([
                'success' => false,
                'error' => $response->body(),
            ], $response->status() ?: 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
    
    /**
     * USSD Push - Le client reçoit une notification USSD pour valider le paiement
     * Flux: Client → Marchand (pour encaisser les paiements de tickets)
     */
    public function ussdPayment(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);

        // 1. Générer un identifiant unique
        $requestId = 'USSD-' . now()->format('YmdHis') . '-' . rand(1000, 9999);

        // 2. Créer la transaction AVANT l'appel API
        $transaction = M_Transaction::create([
            'request_id' => $requestId,
            'phone' => $request->input('phone'),
            'amount' => $request->input('amount'),
            'currency' => 'XOF',
            'status' => 'PENDING',
            'type' => 'USSD_PUSH',
        ]);

        // 3. Appel API Moov - USSD Push
        $response = Http::withoutVerifying()
            ->withBasicAuth(
                config('services.moov.user'),
                config('services.moov.password')
            )
            ->withHeaders([
                'Content-Type' => 'application/json',
                'command-id' => 'ussd-push-api-transaction',
            ])
            ->post(config('services.moov.url') . '/apiaccess/MerchantPayment', [
                'request-id' => $requestId,
                'subscriber-msisdn' => $request->input('phone'),
                'amount' => (float) $request->input('amount'),
                'remarks' => $request->input('remarks', 'Paiement ticket TicketExpress'),
                'extended-data' => new \stdClass(),
            ]);

        // 4. Mise à jour après réponse
        if ($response->successful()) {
            $data = $response->json();

            $transaction->update([
                'transaction_id' => $data['trans-id'] ?? null,
                'moov_status' => $data['status'] ?? null,
                'message' => $data['message'] ?? null,
                'status' => ($data['status'] === '0') ? 'SUCCESS' : (($data['status'] === '100') ? 'PENDING' : 'FAILED'),
                'raw_response' => $data,
            ]);

            return response()->json([
                'success' => ($data['status'] === '0' || $data['status'] === '100'),
                'message' => $data['message'] ?? 'USSD Push envoyé au client',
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

    /**
     * ÉTAPE 1 : Demander l'envoi d'un OTP au client
     * L'API Moov envoie un SMS avec le code OTP au numéro du client
     * Utilise le module MERCHOTPPAY (Merchant OTP Payment)
     */
    public function requestOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);

        // 1. Générer un identifiant unique (format selon doc Moov)
        $requestId = 'EFN-' . Str::random(6) . '-' . Str::random(15);

        // 2. Créer la transaction en attente
        $transaction = M_Transaction::create([
            'request_id' => $requestId,
            'phone' => $request->input('phone'),
            'amount' => $request->input('amount'),
            'currency' => 'XOF',
            'status' => 'OTP_SENT',
            'type' => 'OTP',
        ]);

        // 3. Appel API Moov - Demander l'envoi de l'OTP
        // Selon la documentation: command-id = process-create-mror-otp
        $response = Http::withoutVerifying()
            ->timeout(30)
            ->withBasicAuth(
                config('services.moov.user'),
                config('services.moov.password')
            )
            ->withHeaders([
                'Content-Type' => 'application/json',
                'command-id' => 'process-create-mror-otp',
            ])
            ->post(config('services.moov.url') . '/apiaccess/otpRequest', [
                'request-id' => $requestId,
                'destination' => $request->input('phone'),
                'amount' => (int) $request->input('amount'),
                'remarks' => $request->input('remarks', 'OTP Merchant'),
                'extended-data' => [
                    'module' => 'MERCHOTPPAY'
                ],
            ]);

        if ($response->successful()) {
            $data = $response->json();

            $transaction->update([
                'transaction_id' => $data['trans-id'] ?? null,
                'moov_status' => $data['status'] ?? null,
                'message' => $data['message'] ?? null,
                'raw_response' => $data,
            ]);

            // Status 0 = OTP envoyé avec succès
            if ($data['status'] === '0' || $data['status'] === 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Un code OTP a été envoyé au ' . $request->input('phone'),
                    'request_id' => $requestId,
                    'transaction_id' => $data['trans-id'] ?? null,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $data['message'] ?? 'Erreur lors de l\'envoi de l\'OTP',
                'request_id' => $requestId,
            ]);
        }

        $transaction->update([
            'status' => 'FAILED',
            'message' => 'HTTP ERROR ' . $response->status(),
            'raw_response' => $response->body(),
        ]);

        return response()->json([
            'success' => false,
            'error' => $response->body(),
        ], $response->status() ?: 500);
    }

    /**
     * ÉTAPE 2 : Valider le paiement avec le code OTP reçu par SMS
     */
    public function confirmOtp(Request $request)
    {
        $request->validate([
            'request_id' => 'required|string',
            'otp' => 'required|string',
        ]);

        // 1. Récupérer la transaction existante
        $transaction = M_Transaction::where('request_id', $request->input('request_id'))->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction non trouvée',
            ], 404);
        }

        if ($transaction->status === 'SUCCESS') {
            return response()->json([
                'success' => false,
                'message' => 'Cette transaction a déjà été validée',
            ], 400);
        }

        // 2. Stocker le trans-id original AVANT la confirmation
        $originalTransId = $transaction->transaction_id;

        // 3. Générer un nouveau request-id pour la confirmation
        $confirmRequestId = 'EFN-' . Str::random(6) . '-' . Str::random(15);

        // 4. Construire le payload selon la doc Moov
        // Ajout de ext1 et ext2 comme dans le template de la doc
        $payload = [
            'request-id' => $confirmRequestId,
            'destination' => $transaction->phone,
            'amount' => (int) $transaction->amount,
            'remarks' => 'Merchant Payment with OTP',
            'extended-data' => [
                'module' => 'MERCHOTPPAY',
                'otp' => $request->input('otp'),
                'ext1' => $transaction->request_id,
                'ext2' => 'TicketExpress',
                'trans-id' => $originalTransId,
            ],
        ];

        // Log pour debug
        \Log::info('Moov OTP Confirm Payload', $payload);

        // 5. Appel API Moov - Confirmer avec l'OTP
        // Selon la documentation: command-id = process-commit-otppay
        $response = Http::withoutVerifying()
            ->timeout(30)
            ->withBasicAuth(
                config('services.moov.user'),
                config('services.moov.password')
            )
            ->withHeaders([
                'Content-Type' => 'application/json',
                'command-id' => 'process-commit-otppay',
            ])
            ->post(config('services.moov.url') . '/apiaccess/otpRequest', $payload);

        \Log::info('Moov OTP Confirm Response', ['status' => $response->status(), 'body' => $response->json()]);

        if ($response->successful()) {
            $data = $response->json();

            $transaction->update([
                'transaction_id' => $data['trans-id'] ?? $transaction->transaction_id,
                'moov_status' => $data['status'] ?? null,
                'message' => $data['message'] ?? null,
                'status' => ($data['status'] === '0' || $data['status'] === 0) ? 'SUCCESS' : 'FAILED',
                'raw_response' => $data,
            ]);

            return response()->json([
                'success' => ($data['status'] === '0' || $data['status'] === 0),
                'message' => $data['message'] ?? 'Paiement traité',
                'transaction' => $transaction->fresh(),
            ]);
        }

        $transaction->update([
            'status' => 'FAILED',
            'message' => 'HTTP ERROR ' . $response->status(),
            'raw_response' => $response->body(),
        ]);

        return response()->json([
            'success' => false,
            'error' => $response->body(),
        ], $response->status() ?: 500);
    }

    /**
     * Ancienne méthode OTP (gardée pour compatibilité) - fait les 2 étapes en une
     */
    public function otpPayment(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'otp' => 'required|string',
        ]);

        // 1. Générer un identifiant unique
        $requestId = 'OTP-' . now()->format('YmdHis') . '-' . rand(1000, 9999);

        // 2. Créer la transaction AVANT l'appel API
        $transaction = M_Transaction::create([
            'request_id' => $requestId,
            'phone' => $request->input('phone'),
            'amount' => $request->input('amount'),
            'currency' => 'XOF',
            'status' => 'PENDING',
            'type' => 'OTP',
        ]);

        // 3. Appel API Moov - OTP Payment
        $response = Http::withoutVerifying()
            ->withBasicAuth(
                config('services.moov.user'),
                config('services.moov.password')
            )
            ->withHeaders([
                'Content-Type' => 'application/json',
                'command-id' => 'otp-api-transaction',
            ])
            ->post(config('services.moov.url') . '/apiaccess/otpRequest', [
                'request-id' => $requestId,
                'subscriber-msisdn' => $request->input('phone'),
                'amount' => (float) $request->input('amount'),
                'otp' => $request->input('otp'),
                'remarks' => $request->input('remarks', 'Paiement ticket TicketExpress'),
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
                'success' => ($data['status'] === '0'),
                'message' => $data['message'] ?? 'Paiement traité',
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

    /**
     * Vérifier le statut d'une transaction
     */
    public function checkStatus(Request $request)
    {
        $request->validate([
            'request_id' => 'required|string',
        ]);

        $transaction = M_Transaction::where('request_id', $request->input('request_id'))->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction non trouvée',
            ], 404);
        }

        // Appel API pour vérifier le statut (optionnel - selon l'API Moov)
        $response = Http::withoutVerifying()
            ->withBasicAuth(
                config('services.moov.user'),
                config('services.moov.password')
            )
            ->withHeaders([
                'Content-Type' => 'application/json',
                'command-id' => 'get-transaction-status',
            ])
            ->post(config('services.moov.url') . '/apiaccess/GetTransactionStatus', [
                'request-id' => $request->input('request_id'),
            ]);

        if ($response->successful()) {
            $data = $response->json();

            $transaction->update([
                'moov_status' => $data['status'] ?? $transaction->moov_status,
                'message' => $data['message'] ?? $transaction->message,
                'status' => ($data['status'] === '0') ? 'SUCCESS' : (($data['status'] === '100') ? 'PENDING' : 'FAILED'),
                'raw_response' => $data,
            ]);
        }

        return response()->json([
            'success' => true,
            'transaction' => $transaction->fresh(),
        ]);
    }

    /**
     * e-Money Transfer - Marchand → Client (pour remboursement par exemple)
     * Conservé pour les cas où vous devez envoyer de l'argent au client
     */
    public function transfer(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);

        // 1. Générer un identifiant unique
        $requestId = 'TX-' . now()->format('YmdHis') . '-' . rand(1000, 9999);

        // 2. Créer la transaction AVANT l'appel API
        $transaction = M_Transaction::create([
            'request_id' => $requestId,
            'phone' => $request->input('phone'),
            'amount' => $request->input('amount'),
            'currency' => 'XOF',
            'status' => 'PENDING',
            'type' => 'TRANSFER',
        ]);

        // 3. Appel API Moov
        $response = Http::withoutVerifying()
            ->withBasicAuth(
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
                'amount' => (float) $transaction->amount,
                'remarks' => $request->input('remarks', 'Transfert TicketExpress'),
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
                'success' => ($data['status'] === '0'),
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
