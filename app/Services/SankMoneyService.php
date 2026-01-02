<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SankMoneyService
{
    protected $clientId;
    protected $apiKey;
    protected $baseUrl;
    protected $retrieveUrl;

    public function __construct()
    {
        $this->clientId = config('services.sankmoney.client_id');
        $this->apiKey = config('services.sankmoney.api_key');
        $this->baseUrl = config('services.sankmoney.base_url');
        $this->retrieveUrl = config('services.sankmoney.retrieve_url');
    }

    /**
     * Étape 1 : initier le paiement (OTP)
     */
    public function initPayment($data)
    {
        return Http::post(
            "{$this->baseUrl}/v1/initPayment",
            $data + [
                'clientId' => $this->clientId,
                'key' => $this->apiKey
            ]
        )->json();
    }

    /**
     * Étape 2 : confirmer le paiement
     */
    public function confirmPayment($data)
    {
        return Http::post(
            "{$this->baseUrl}/v1/confirmPayment",
            $data + [
                'clientId' => $this->clientId,
                'key' => $this->apiKey
            ]
        )->json();
    }

    /**
     * Consulter le solde
     */
    public function checkBalance()
    {
        return Http::get(
            "{$this->retrieveUrl}/v1/checkBalance",
            [
                'clientId' => $this->clientId,
                'key' => $this->apiKey
            ]
        )->json();
    }

    /**
     * Dernières transactions
     */
    public function lastTransactions()
    {
        return Http::get(
            "{$this->retrieveUrl}/v1/lastTransactions",
            [
                'clientId' => $this->clientId,
                'key' => $this->apiKey
            ]
        )->json();
    }
}
