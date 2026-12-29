<?php
declare(strict_types=1);
// Thaddeus Tagoe | 22487349 | Question 2
require_once __DIR__ . '/products.php';
$milk = new FoodItem('Milk', 15, 'FD-001', '2026-12-28');
$rice = new FoodItem('Rice', 120, 'FD-002', '2026-12-29');
$radio = new ElectronicItem('Radio', 200, 'EL-001', 6);
$phone = new SmartPhone('Phone', 1000, 'EL-002', 12, 128);
foreach ([$milk, $rice, $radio, $phone] as $item) { echo $item->getSummary(), PHP_EOL; }
foreach ([$milk, $rice] as $food) {
    echo $food->getSku(), ' on 2026-12-29: ', $food->isExpired('2026-12-29') ? 'expired' : 'not expired', PHP_EOL;
}
$phone->applyDiscount(10);
echo $phone->getSummary(), PHP_EOL;
echo 'Product? ', $phone instanceof Product ? 'yes' : 'no', ' | parent: ', get_parent_class($phone), PHP_EOL;
try { $phone->applyDiscount(101); } catch (InvalidArgumentException $e) { echo $e->getMessage(), PHP_EOL; }
try { new FoodItem('Milk', 15, 'FD-003', '2026-02-31'); } catch (InvalidArgumentException $e) { echo $e->getMessage(), PHP_EOL; }
