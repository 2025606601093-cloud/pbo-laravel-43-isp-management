<?php

namespace App\Services;

abstract class BillingMethod
{
    abstract public function calculateFee(float $amount): float;

    public function getDescription(): string
    {
        return 'Internet service billing method';
    }
}