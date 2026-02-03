<?php
declare(strict_types=1);

/**
 * Question 3: Cart System - Item Class
 * 
 * Represents a single item in the cart with quantity and price
 */

class Item
{
    public function __construct(
        public int $id,
        public string $name,
        public int $quantity,
        public float $price
    ) {}

    public function getTotal(): float
    {
        return $this->quantity * $this->price;
    }
}
