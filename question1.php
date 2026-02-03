<?php
declare(strict_types=1);

/**
 * Question 1: Print all nested key–value pairs at any depth
 * 
 * Approach:
 * - Use recursion to traverse nested arrays
 * - Track depth for readable indentation
 * - Works for arrays of arrays indefinitely
 */

function printNested(array $data, int $depth = 0): void
{
    $indent = str_repeat('  ', $depth);

    foreach ($data as $key => $value) {
        if (is_array($value)) {
            echo "{$indent}{$key}:\n";
            printNested($value, $depth + 1);
        } else {
            $display = var_export($value, true);
            echo "{$indent}{$key}: {$display}\n";
        }
    }
}

function demoQuestion1(): void
{
    $guests = [
        [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'account' => [
                'account_id' => 123,
                'type' => 'premium',
            ],
        ],
        [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'account' => [
                'account_id' => 456,
                'type' => 'basic',
            ],
        ],
    ];

    echo "=== Question 1: Print Nested Arrays ===\n";
    echo "Goal: Print all nested key/value pairs (any depth).\n\n";
    echo "Output:\n";
    echo "---------------------------------------\n";
    printNested($guests);
    echo "\n";
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    demoQuestion1();
}
