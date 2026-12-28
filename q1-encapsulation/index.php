<?php
declare(strict_types=1);
// Abdul-Majeed Farid | Student ID: 22469952 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22469952", "  Abdul-Majeed Farid  ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")\n";
echo "Average before adding scores: " . number_format($record->getAverage(), 2) . "\n";

$record->setName("  Abdul-Majeed Farid  ");
$tests = [
    ["DCIT 201", 85],
    ["DCIT 203", 76],
    ["DCIT 205", 68],
    ["DCIT 207", 101],
    ["DCIT 201", 90],
    ["dcit201", 80],
    ["DCIT 209", -1],
];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? "Added" : "Rejected";
    echo "$code ($score): $result\n";
}
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . number_format($record->getAverage(), 2) . "\n";
echo "DCIT 201 score: " . $record->getScore("DCIT 201") . "\n";
foreach (["DCIT 201", "DCIT 203", "DCIT 205", "DCIT 999"] as $code) {
    echo "$code grade: " . $record->getGrade($code) . "\n";
}

try {
    new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: " . $e->getMessage() . "\n";
}
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Private scores cannot be accessed.\n";
}
try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Readonly student ID cannot be changed.\n";
}
