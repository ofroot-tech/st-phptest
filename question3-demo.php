<?php
/**
 * Question 3: Complete Example Usage
 * 
 * Demonstrates the entire cart system in action
 */

require_once __DIR__ . '/Cart.php';
require_once __DIR__ . '/Customer.php';
require_once __DIR__ . '/Item.php';
require_once __DIR__ . '/Address.php';

echo "=== Question 3: Cart System Demo ===\n\n";

// Create a customer
$customer = new Customer('John', 'Doe');

// Add addresses
$homeAddress = new Address(
    '123 Main St',
    'Apt 4B',
    'San Francisco',
    'CA',
    '94102'
);

$workAddress = new Address(
    '456 Market St',
    null,
    'San Francisco',
    'CA',
    '94103'
);

$customer->addAddress($homeAddress);
$customer->addAddress($workAddress);

// Create cart
$cart = new Cart($customer);

// Add items
$cart->addItem(new Item(1, 'Wireless Mouse', 2, 29.99));
$cart->addItem(new Item(2, 'USB-C Cable', 3, 15.50));
$cart->addItem(new Item(3, 'Laptop Stand', 1, 89.99));

// Set shipping address
$cart->setShippingAddress($homeAddress);

// Display cart summary
$cart->printSummary();

// Also show individual calculations
echo "\n=== Detailed Breakdown ===\n";
echo "Subtotal: $" . number_format($cart->getSubtotal(), 2) . "\n";
echo "Tax (7%): $" . number_format($cart->getTax(), 2) . "\n";
echo "Shipping: $" . number_format($cart->getShippingCost(), 2) . "\n";
echo "Total: $" . number_format($cart->getTotal(), 2) . "\n";
