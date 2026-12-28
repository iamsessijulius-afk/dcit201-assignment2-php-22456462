<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 2: Inheritance (Campus Shop Products) - test program

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php'; // this also loads ElectronicItem and Product

$today = '2026-12-27';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Campus Phone X', 2500.00, 'SP-001', 24, 128);

echo '--- Summaries ---' . PHP_EOL;
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo "--- Expiry check on $today ---" . PHP_EOL;
echo 'Rice expired: ' . ($rice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo 'Milk expired: ' . ($milk->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

echo '--- 10% discount on the phone ---' . PHP_EOL;
$phone->applyDiscount(10); // inherited from Product
echo $phone->getSummary() . PHP_EOL;
echo 'SKU: ' . $phone->getSku() . PHP_EOL;
printf('Price: GHS %.2f' . PHP_EOL, $phone->getPrice());

echo '--- Invalid discount ---' . PHP_EOL;
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

echo '--- Class relationships ---' . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class($kettle) . PHP_EOL;
