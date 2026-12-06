<?php

namespace App\Services;

use App\Payments\PaymentStrategy;

class PaymentService
{
    private PaymentStrategy $paymentMethod;

    public function __construct(PaymentStrategy $paymentMethod)
    {
        $this->paymentMethod = $paymentMethod;
    }

    public function processPayment(float $amount): string
    {
        return $this->paymentMethod->pay($amount);
    }
}