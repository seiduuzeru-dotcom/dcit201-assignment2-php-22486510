<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function getName(): string
    {
        return "Bank Transfer";
    }

    public function calculateFee(float $amount): float
    {
        return 3.50;
    }

    public function processPayment(float $amount): string
    {
        return "Bank transfer processed successfully.";
    }
}