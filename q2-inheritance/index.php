<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 2: Inheritance Testing

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "========================================\n";
echo "       PRODUCT INHERITANCE SYSTEM\n";
echo "========================================\n\n";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-12-31"
);

$food2 = new FoodItem(
    "Milo 1kg",
    85.00,
    "FD-002",
    "2027-12-31"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Bluetooth Speaker",
    350.00,
    "EL-001",
    12
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy A55",
    2500.00,
    "EL-002",
    24,
    256
);

// Display product summaries
echo "PRODUCT SUMMARIES\n";
echo "-----------------\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Test expiry dates
echo "EXPIRY TESTING\n";
echo "--------------\n";

$today = date('Y-m-d');

echo "Today: " . $today . "\n";

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes\n" : "No\n";

echo "Milo expired: ";
echo $food2->isExpired($today) ? "Yes\n" : "No\n\n";

// Test inherited discount method
echo "DISCOUNT TESTING\n";
echo "----------------\n";

echo "Phone price before discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Phone price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo "Updated phone summary:\n";
echo $phone->getSummary() . "\n\n";

// Test multilevel inheritance
echo "INHERITANCE TESTING\n";
echo "-------------------\n";

echo "Is SmartPhone a Product? ";
echo $phone instanceof Product ? "Yes\n" : "No\n";

echo "Is SmartPhone an ElectronicItem? ";
echo $phone instanceof ElectronicItem ? "Yes\n" : "No\n";

echo "Direct parent of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "Parent of ElectronicItem: "
    . get_parent_class(ElectronicItem::class) . "\n";

echo "\n========================================\n";
echo "           END OF TESTING\n";
echo "========================================\n";
