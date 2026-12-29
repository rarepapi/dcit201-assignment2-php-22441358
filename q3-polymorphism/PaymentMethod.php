<?php

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}