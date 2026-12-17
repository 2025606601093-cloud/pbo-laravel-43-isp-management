<?php

namespace App\Services;

class CashBilling extends BillingMethod
{
    public function calculateFee(float $amount): float
    {
        return $amount;
    }

    public function getDescription(): string
    {
        return 'Cash payment method';
    }
}