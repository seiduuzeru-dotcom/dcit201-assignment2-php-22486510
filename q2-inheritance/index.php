<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 2: Inheritance Testing

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$milk = new FoodItem(
    "Peak Milk",
    45.00,
    "FD-002",
    "2027-06-20"
);

// Create an electronic item
$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy S25",
    6500.00,
    "SP-001",
    24,
    256
);

// Display product summaries
echo "===== PRODUCT SUMMARIES =====\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry
echo "\n===== FOOD EXPIRY CHECK =====\n";

echo "Rice expired: ";
var_dump($rice->isExpired("2026-12-28"));

echo "Milk expired: ";
var_dump($milk->isExpired("2026-12-28"));

// Apply discount to smartphone
echo "\n===== APPLYING PHONE DISCOUNT =====\n";

echo "Original Price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price After 10% Discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo $phone->getSummary() . "\n";

// Test inheritance
echo "\n===== INHERITANCE TESTING =====\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "Direct Parent Class: "
    . get_parent_class($phone) . "\n";

echo "Grandparent Class: "
    . get_parent_class(ElectronicItem::class) . "\n";

echo "\n===== TESTING COMPLETED =====\n";