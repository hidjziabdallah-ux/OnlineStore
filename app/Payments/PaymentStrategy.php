<?php

namespace App\Payments;

interface PaymentStrategy
{
    public function pay(float $amount): string;
}