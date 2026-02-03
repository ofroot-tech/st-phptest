<?php
declare(strict_types=1);

/**
 * Question 3: Cart System - Customer Class
 * 
 * Represents a customer with name and multiple addresses
 */

require_once __DIR__ . '/Address.php';

class Customer
{
    private array $addresses = [];

    public function __construct(
        public string $firstName,
        public string $lastName
    ) {}

    public function addAddress(Address $address): void
    {
        $this->addresses[] = $address;
    }

    public function getAddresses(): array
    {
        return $this->addresses;
    }

    public function getFullName(): string
    {
        return "{$this->firstName} {$this->lastName}";
    }
}
