<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): void
{
    $fee = $method->calculateFee($amount);
    $total = $amount + $fee;

    echo "Payment Method: " . $method->getName() . "\n";
    echo "Amount: GHS " . number_format($amount, 2) . "\n";
    echo "Transaction Fee: GHS " . number_format($fee, 2) . "\n";
    echo "Total: GHS " . number_format($total, 2) . "\n";
    echo $method->processPayment($amount) . "\n";
    echo "-----------------------------\n";
}

// Create payment methods
$mobileMoney = new MobileMoney(Network::MTN, "0241234567");
$card = new CardPayment("1234567890123456");
$cash = new CashPayment();
$bank = new BankTransfer();

// Test each payment method
echo "===== PAYMENT TESTING =====\n\n";

checkout($mobileMoney, 200.00);
checkout($card, 200.00);
checkout($cash, 200.00);
checkout($bank, 200.00);

// Test invalid mobile money number
echo "\n===== INVALID MOBILE MONEY TEST =====\n";

try {
    $invalidMobile = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}