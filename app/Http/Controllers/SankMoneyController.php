<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\SankMoneyService;
use Illuminate\Http\Request;

class SankMoneyController extends Controller
{
    protected $sankmoney;

    public function __construct(SankMoneyService $sankmoney)
    {
        $this->sankmoney = $sankmoney;
    }

    // Étape 1 : Demande OTP
    public function init(Request $request)
    {
        $request->validate([
            'phoneNumber' => 'required',
            'amount' => 'required|numeric',
        ]);

        return $this->sankmoney->initPayment([
            'country' => 'BF',
            'phoneNumber' => $request->phoneNumber,
            'amount' => $request->amount,
            'description' => 'Paiement commande'
        ]);
    }

    // Étape 2 : Confirmation
    public function confirm(Request $request)
    {
        $request->validate([
            'phoneNumber' => 'required',
            'amount' => 'required|numeric',
            'codeOtp' => 'required'
        ]);

        return $this->sankmoney->confirmPayment([
            'country' => 'BF',
            'phoneNumber' => $request->phoneNumber,
            'amount' => $request->amount,
            'codeOtp' => $request->codeOtp
        ]);
    }

    public function balance()
    {
        return $this->sankmoney->checkBalance();
    }

    public function transactions()
    {
        return $this->sankmoney->lastTransactions();
    }
}
