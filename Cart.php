<?php
declare(strict_types=1);

/**
 * Question 3: Cart System - Cart Class
 * 
 * Main cart implementation with tax, shipping, and total calculations
 */

require_once __DIR__ . '/Customer.php';
require_once __DIR__ . '/Item.php';
require_once __DIR__ . '/Address.php';
require_once __DIR__ . '/ShippingAPI.php';

class Cart
{
    private const TAX_RATE = 0.07;

    private array $items = [];
    private ?Address $shipTo = null;

    public function __construct(private Customer $customer) {}

    public function addItem(Item $item): void
    {
        $this->items[] = $item;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function setShippingAddress(Address $address): void
    {
        $this->shipTo = $address;
    }

    public function getShippingAddress(): ?Address
    {
        return $this->shipTo;
    }

    public function getCustomer(): Customer
    {
        return $this->customer;
    }

    public function getSubtotal(): float
    {
        return array_reduce(
            $this->items,
            static fn (float $sum, Item $item): float => $sum + $item->getTotal(),
            0.0
        );
    }

    public function getTax(): float
    {
        return $this->getSubtotal() * self::TAX_RATE;
    }

    public function getShippingCost(): float
    {
        if ($this->shipTo === null) {
            return 0.0;
        }
        
        // Assume external API exists
        return ShippingAPI::getRate($this->shipTo, $this->items);
    }

    public function getTotal(): float
    {
        return $this->getSubtotal() + $this->getTax() + $this->getShippingCost();
    }

    public function printSummary(): void
    {
        echo "=======================================\n";
        echo "CART SUMMARY\n";
        echo "=======================================\n\n";
        
        echo "Customer: {$this->customer->getFullName()}\n\n";
        
        echo "Items:\n";
        echo "---------------------------------------\n";
        foreach ($this->items as $item) {
            $itemTotal = number_format($item->getTotal(), 2);
            $itemPrice = number_format($item->price, 2);
            echo "  {$item->name}\n";
            echo "    Qty: {$item->quantity} × \${$itemPrice} = \${$itemTotal}\n";
        }
        
        if ($this->shipTo) {
            echo "\nShipping Address:\n";
            echo "---------------------------------------\n";
            $addressLines = explode("\n", $this->shipTo->getFullAddress());
            foreach ($addressLines as $line) {
                echo "  {$line}\n";
            }
        }
        
        echo "\nTotals:\n";
        echo "---------------------------------------\n";
        echo "  Subtotal:    $" . number_format($this->getSubtotal(), 2) . "\n";
        echo "  Tax (7%):    $" . number_format($this->getTax(), 2) . "\n";
        echo "  Shipping:    $" . number_format($this->getShippingCost(), 2) . "\n";
        echo "---------------------------------------\n";
        echo "  TOTAL:       $" . number_format($this->getTotal(), 2) . "\n";
        echo "=======================================\n";
    }
}
