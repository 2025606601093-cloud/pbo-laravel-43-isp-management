<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Services\HomeFiberPlan;
use App\Services\BusinessDedicatedPlan;
use App\Contracts\AutoSuspendInterface;

class AutoSuspendExpiredSubscriptions extends Command
{
    protected $signature = 'subscriptions:auto-suspend';

    protected $description = 'Automatically suspend expired internet subscriptions';

    public function handle(): int
    {
        $subscriptions = Subscription::with('internetPackage')
            ->where('status', 'active')
            ->whereDate('end_date', '<=', today())
            ->get();

        $suspendedCount = 0;

        foreach ($subscriptions as $subscription) {
            $package = $subscription->internetPackage;

            if (!$package) {
                continue;
            }

            $plan = match ($package->plan_type) {
                'home_fiber' => new HomeFiberPlan($package),
                'business_dedicated' => new BusinessDedicatedPlan($package),
                default => null,
            };

            if (
                $plan instanceof AutoSuspendInterface &&
                $plan->shouldSuspend($subscription)
            ) {
                if ($plan->suspend($subscription)) {
                    $suspendedCount++;
                }
            }
        }

        $this->info("Suspended subscriptions: {$suspendedCount}");

        return self::SUCCESS;
    }
}