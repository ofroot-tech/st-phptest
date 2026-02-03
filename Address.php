<?php
declare(strict_types=1);

/**
 * Question 3: Cart System - Address Class
 * 
 * Represents a physical address for shipping or billing
 */

class Address
{
    public function __construct(
        public string $line1,
        public ?string $line2,
        public string $city,
        public string $state,
        public string $zip
    ) {}

    public function getFullAddress(): string
    {
        $parts = [$this->line1];
        if ($this->line2) {
            $parts[] = $this->line2;
        }
        $parts[] = "{$this->city}, {$this->state} {$this->zip}";
        
        return implode("\n", $parts);
    }
}
