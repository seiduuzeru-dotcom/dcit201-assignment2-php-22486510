<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function calculateFee(float $amount): float;

    public function processPayment(float $amount): string;
}