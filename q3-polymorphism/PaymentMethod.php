<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
