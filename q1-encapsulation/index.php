<?php
// Evans Otoo | 22470962 | Question 1/encapsulation
require_once __DIR__ . '/StudentRecord.php';

function show(bool $result): string
{
    return $result ? "added" : "rejected";
}

$record = new StudentRecord("22470962", "Evans Otoo");

echo "DCIT 201, 85: " . show($record->addScore("DCIT 201", 85)) . PHP_EOL;
echo "DCIT 203, 72: " . show($record->addScore("DCIT 203", 72)) . PHP_EOL;
echo "MATH 223, 64: " . show($record->addScore("MATH 223", 64)) . PHP_EOL;
echo "DCIT 205, 120: " . show($record->addScore("DCIT 205", 120)) . PHP_EOL;
echo "DCIT 201, 90 (duplicate): " . show($record->addScore("DCIT 201", 90)) . PHP_EOL;
echo "dcit201, 70 (bad code): " . show($record->addScore("dcit201", 70)) . PHP_EOL;

echo "Courses: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;

foreach (["DCIT 201", "DCIT 203", "MATH 223", "UGRC 210"] as $code) {
    echo "$code grade: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}