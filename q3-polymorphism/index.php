<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 3: Polymorphism Testing

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

// Common checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Payment Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "========================================\n";
echo "       PAYMENT POLYMORPHISM SYSTEM\n";
echo "========================================\n\n";

$amount = 200.00;

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("Ghana Commercial Bank")
];

// Process payments
echo "PAYMENT TESTING\n";
echo "---------------\n";

$totalFees = 0.00;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}

echo "\nTOTAL TRANSACTION FEES\n";
echo "----------------------\n";
echo "Total fees: GHS " . number_format($totalFees, 2) . "\n\n";

echo "INVALID MOBILE MONEY TEST\n";
echo "-------------------------\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

    echo "Invalid number accepted.\n";
} catch (InvalidArgumentException $e) {
    echo "Invalid number rejected: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
echo "           END OF TESTING\n";
echo "========================================\n";
