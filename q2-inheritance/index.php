<?php
// Evans Otoo | 22470962 | Question /inheritance

require_once __DIR__ . '/Products.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-08-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Tecno Spark", 1500, "PH-001", 12, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = "2026-12-24";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . " expired: " . ($food->isExpired($today) ? "Yes" : "No") . PHP_EOL;
}

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . PHP_EOL;

echo "Phone is a Product: " . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . PHP_EOL;