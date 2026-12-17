<?php

namespace App\Services;

use App\Models\InternetPackage as InternetPackageModel;

abstract class InternetPackage
{
    protected InternetPackageModel $package;

    public function __construct(InternetPackageModel $package)
    {
        $this->package = $package;
    }

    abstract public function getPlanName(): string;

    abstract public function getFeatures(): array;

    public function getPackageData(): array
    {
        return [
            'id' => $this->package->id,
            'name' => $this->package->name,
            'speed_mbps' => $this->package->speed_mbps,
            'price' => (float) $this->package->price,
            'duration_days' => $this->package->duration_days,
            'plan_type' => $this->package->plan_type,
        ];
    }

    public function getMonthlyPrice(): float
    {
        return (float) $this->package->price;
    }
}