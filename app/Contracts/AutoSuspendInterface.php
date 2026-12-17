<?php

namespace App\Contracts;

use App\Models\Subscription;

interface AutoSuspendInterface
{
    public function shouldSuspend(Subscription $subscription): bool;

    public function suspend(Subscription $subscription): bool;
}