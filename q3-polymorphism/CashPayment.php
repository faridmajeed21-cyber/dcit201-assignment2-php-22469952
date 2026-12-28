<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
