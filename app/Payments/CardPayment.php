<?php

namespace App\Payments;

class CardPayment implements PaymentStrategy
{
    public function pay(float $amount): string
    {
        return "Payment of {$amount} TL completed by card.";
    }
}