<?php

namespace App\Payments;

class CashPayment implements PaymentStrategy
{
    public function pay(float $amount): string
    {
        return "Payment of {$amount} TL completed by cash.";
    }
}