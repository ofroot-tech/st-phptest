<?php
declare(strict_types=1);

/**
 * Question 3: Cart System - Shipping API Stub
 * 
 * Mock shipping rate calculator
 * In production, this would integrate with actual shipping carriers
 */

require_once __DIR__ . '/Address.php';

class ShippingAPI
{
    public static function getRate(Address $address, array $items): float
    {
        // Mock implementation - returns flat rate
        // In production, would calculate based on:
        // - Destination address
        // - Package weight/dimensions
        // - Shipping speed
        // - Carrier rates
        
        return 12.99; // mocked flat rate
    }
}
