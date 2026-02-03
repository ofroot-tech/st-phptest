<?php
/**
 * Question 2: Sort by keys at any depth (e.g. last_name AND account_id)
 * 
 * Approach:
 * 1. Recursively extract values by key
 * 2. Build a composite sort key
 * 3. Use usort for sorting
 */

/**
 * Recursively find a value by key in nested arrays
 */
function findValueByKey(array $data, string $targetKey)
{
    foreach ($data as $key => $value) {
        if ($key === $targetKey) {
            return $value;
        }
        if (is_array($value)) {
            $found = findValueByKey($value, $targetKey);
            if ($found !== null) {
                return $found;
            }
        }
    }
    return null;
}

/**
 * Sort array by multiple nested keys
 */
function sortByNestedKeys(array &$data, array $keys): void
{
    usort($data, function ($a, $b) use ($keys) {
        foreach ($keys as $key) {
            $valA = findValueByKey($a, $key);
            $valB = findValueByKey($b, $key);

            if ($valA == $valB) {
                continue;
            }
            return $valA <=> $valB;
        }
        return 0;
    });
}

// Example usage
if (basename(__FILE__) === basename($_SERVER['PHP_SELF'])) {
    $guests = [
        [
            'first_name' => 'Charlie',
            'last_name' => 'Brown',
            'account' => ['account_id' => 789]
        ],
        [
            'first_name' => 'Alice',
            'last_name' => 'Brown',
            'account' => ['account_id' => 123]
        ],
        [
            'first_name' => 'Bob',
            'last_name' => 'Anderson',
            'account' => ['account_id' => 456]
        ]
    ];

    echo "=== Question 2: Sort by Nested Keys ===\n\n";
    echo "Before sorting:\n";
    foreach ($guests as $guest) {
        echo "{$guest['first_name']} {$guest['last_name']} (ID: {$guest['account']['account_id']})\n";
    }

    sortByNestedKeys($guests, ['last_name', 'account_id']);

    echo "\nAfter sorting by last_name, then account_id:\n";
    foreach ($guests as $guest) {
        echo "{$guest['first_name']} {$guest['last_name']} (ID: {$guest['account']['account_id']})\n";
    }
}
