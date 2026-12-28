<?php
declare(strict_types=1);
// Name:Samuel Adriel Papa Nii Tettey | Student ID: 22441358 | Question 2

require __DIR__ . '/Products.php';
$old = new FoodItem('Milk', 15, 'FD-001', '2026-01-01');
$fresh = new FoodItem('Rice', 120, 'FD-002', '2028-01-01');
$radio = new ElectronicItem('Radio', 250, 'EL-001', 12);
$phone = new SmartPhone('Phone', 1500, 'EL-002', 24, 128);
foreach ([$old,$fresh,$radio,$phone] as $item) echo $item->getSummary() . PHP_EOL;
foreach ([$old,$fresh] as $item) echo 'Expired: ' . ($item->isExpired('2026-12-28') ? 'yes' : 'no') . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;
echo 'Phone is Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'Direct parent: ' . get_parent_class($phone) . PHP_EOL;

