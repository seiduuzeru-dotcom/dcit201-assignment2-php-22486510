<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $maskedNumber;

    public function __construct(string $cardNumber)
    {
        if (!preg_match('/^\d{16}$/', $cardNumber)) {
            throw new InvalidArgumentException(
                "Card number must contain exactly 16 digits."
            );
        }

        $this->maskedNumber = "************" . substr($cardNumber, -4);
    }

    public function getName(): string
    {
        return "Card Payment (" . $this->maskedNumber . ")";
    }

    public function calculateFee(float $amount): float
    {
        return $amount * 0.025;
    }

    public function processPayment(float $amount): string
    {
        return "Card payment processed successfully.";
    }
}