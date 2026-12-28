<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 3: Polymorphism (Checkout Payment Methods) - test program

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200;

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('0000111122223456'), // made-up number
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo '--- Checkout ---' . PHP_EOL;
$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}
printf('Total of all fees: GHS %.2f' . PHP_EOL, $totalFees);

echo '--- Invalid mobile money number ---' . PHP_EOL;
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
