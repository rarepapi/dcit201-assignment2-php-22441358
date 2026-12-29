<?php

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}