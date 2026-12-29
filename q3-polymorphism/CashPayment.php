<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function calculateFee(float $amount): float
    {
        return 0.0;
    }

    public function processPayment(float $amount): string
    {
        return "Cash payment received successfully.";
    }
}