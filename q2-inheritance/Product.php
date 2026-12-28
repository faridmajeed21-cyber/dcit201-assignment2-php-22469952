<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 2

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS " . number_format($this->price, 2, '.', '');
    }

    public function applyDiscount(float $percent): void
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100.");
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
