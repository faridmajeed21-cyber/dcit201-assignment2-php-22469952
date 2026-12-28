<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ["Student" => "Ama", "Course" => "DCIT 201", "Score" => 82],
    ["Student" => "Kwame", "Course" => "DCIT 201", "Score" => 76],
    ["Student" => "Abena", "Course" => "DCIT 201", "Score" => 91],
];
$exporters = [
    new CsvExporter("Lab Scores", "2026-12-28"),
    new MarkdownExporter("Lab Scores", "2026-12-28"),
];
foreach ($exporters as $exporter) {
    echo strtoupper($exporter->getFileExtension()) . " report:\n";
    echo $exporter->export($rows);
    echo "Saved: " . saveReport($exporter, $rows, "lab_scores") . "\n\n";
}

try {
    new ReportExporter("Lab Scores", "2026-12-28");
} catch (Error $e) {
    echo "Abstract ReportExporter cannot be instantiated.\n";
}
