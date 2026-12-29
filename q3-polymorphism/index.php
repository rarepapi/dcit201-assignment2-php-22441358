<?php
declare(strict_types=1);
// Name: Samuel Adriel Papa Nii Tettey | Student ID: 22441358 | Question 3

require __DIR__ . '/Network.php';
require __DIR__ . '/PaymentMethod.php';
require __DIR__ . '/MobileMoney.php';
require __DIR__ . '/CardPayment.php';
require __DIR__ . '/CashPayment.php';
require __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567890123456'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];
$fees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;
    $fees += $method->getFee(200);
}
printf("Total fees: GHS %.2f\n", $fees);

try {
    new MobileMoney(Network::MTN, '123');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

