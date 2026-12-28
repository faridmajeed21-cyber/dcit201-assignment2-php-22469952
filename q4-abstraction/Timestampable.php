<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
