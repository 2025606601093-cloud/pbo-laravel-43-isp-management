<?php

namespace App\Services;

use App\Models\InternetPackage as InternetPackageModel;
use App\Exceptions\InvalidPackagePriceException;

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
    public function validatePackagePrice(): bool
{
    try {
        if ($this->package->price <= 0) {
            throw new InvalidPackagePriceException(
                'Package price must be greater than zero.'
            );
        }

        return true;

    } catch (InvalidPackagePriceException $exception) {
        error_log($exception->getMessage());

        return false;
    }
}

    public function getMonthlyPrice(): float
    {
        return (float) $this->package->price;
    }
    final public function getCurrencyCode(): string
{
    return 'IDR';
}
    public function getPackage(): InternetPackageModel
{
    return $this->package;
}

public function setPackage(InternetPackageModel $package): void
{
    $this->package = $package;
}
    public function __destruct()
{
    error_log('InternetPackage object has been destroyed.');
}
}