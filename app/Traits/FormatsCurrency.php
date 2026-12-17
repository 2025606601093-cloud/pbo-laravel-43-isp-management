<?php

namespace App\Traits;

trait FormatsCurrency
{
    public function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}