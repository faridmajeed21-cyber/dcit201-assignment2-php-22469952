<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
