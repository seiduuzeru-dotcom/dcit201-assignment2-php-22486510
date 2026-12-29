<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 3: Polymorphism

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phoneNumber
    ) {
        if (!preg_match('/^0\d{9}$/', $phoneNumber)) {
            throw new InvalidArgumentException(
                "Phone number must contain 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function calculateFee(float $amount): float
    {
        return $amount * 0.01;
    }

    public function processPayment(float $amount): string
    {
        return "Mobile Money payment processed successfully.";
    }
}