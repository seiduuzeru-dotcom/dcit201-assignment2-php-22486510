<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 2: Inheritance

require_once 'Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " - Warranty: " . $this->warrantyMonths . " months";
    }
}