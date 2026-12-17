<?php

namespace App\Services;

use App\Traits\FormatsCurrency;

abstract class BillingMethod
{
    use FormatsCurrency;

    abstract public function calculateFee(float $amount): float;

    public function getDescription(): string
    {
        return 'Internet service billing method';
    }
}