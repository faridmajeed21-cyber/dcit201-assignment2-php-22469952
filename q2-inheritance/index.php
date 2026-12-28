<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk", 25, "FD-002", "2026-12-20");
$headphones = new ElectronicItem("Headphones", 180, "EL-001", 6);
$phone = new SmartPhone("Smartphone", 2500, "EL-002", 12, 128);

foreach ([$rice, $milk, $headphones, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = "2026-12-28";
echo "Checking expiry on $today\n";
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";
echo "Phone SKU: " . $phone->getSku() . "\n";
echo "Phone price before discount: GHS " . number_format($phone->getPrice(), 2, '.', '') . "\n";

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";
echo "SmartPhone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent: " . get_parent_class($phone) . "\n";
echo "ElectronicItem parent: " . get_parent_class(ElectronicItem::class) . "\n";

try {
    $phone->applyDiscount(110);
} catch (InvalidArgumentException $e) {
    echo "Invalid discount rejected: " . $e->getMessage() . "\n";
}
