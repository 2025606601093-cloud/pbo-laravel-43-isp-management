<?php

namespace App\Services;

class CustomerProfile
{
    private string $name;
    private string $phone;
    private string $address;

    public function __construct(
        string $name,
        string $phone,
        string $address
    ) {
        $this->name = $name;
        $this->phone = $phone;
        $this->address = $address;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function updatePhone(string $phone): void
    {
        $this->phone = $phone;
    }
}