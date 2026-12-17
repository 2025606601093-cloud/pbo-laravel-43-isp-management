<?php

namespace App\Services;

use App\Contracts\AutoSuspendInterface;
use App\Models\Subscription;
use Carbon\Carbon;

class HomeFiberPlan extends InternetPackage implements AutoSuspendInterface
{
    public function getPlanName(): string
    {
        return 'Home Fiber - ' . $this->package->name;
    }

    public function getFeatures(): array
    {
        return [
            'Home Fiber Internet',
            'Speed: ' . $this->package->speed_mbps . ' Mbps',
            'Monthly Price: Rp ' . number_format($this->getMonthlyPrice(), 0, ',', '.'),
        ];
    }

    public function shouldSuspend(Subscription $subscription): bool
    {
        return $subscription->status === 'active'
            && $subscription->end_date
            && Carbon::parse($subscription->end_date)->isPast();
    }

    public function suspend(Subscription $subscription): bool
    {
        if (!$this->shouldSuspend($subscription)) {
            return false;
        }

        $subscription->status = 'suspended';

        return $subscription->save();
    }
}