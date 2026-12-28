<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $directory = __DIR__ . '/output';
    if (!is_dir($directory) && !mkdir($directory, 0777, true)) {
        throw new RuntimeException("Could not create output folder.");
    }
    $filename = $basename . "." . $e->getFileExtension();
    $path = $directory . "/" . $filename;
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save report.");
    }
    return "output/" . $filename;
}
