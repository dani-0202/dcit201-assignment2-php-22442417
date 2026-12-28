<?php
// Name: Daniel Gyasi | Student ID: 22442417 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(bool $result): string
{
    return $result ? 'added' : 'rejected';
}

$record = new StudentRecord('22442417', 'Daniel Gyasi');
echo "Record for {$record->getName()} ({$record->studentId})\n";

echo "\nValid scores\n";
echo 'DCIT 201, 85: ' . show($record->addScore('DCIT 201', 85)) . "\n";
echo 'MATH 223, 72: ' . show($record->addScore('MATH 223', 72)) . "\n";
echo 'STAT 221, 64: ' . show($record->addScore('STAT 221', 64)) . "\n";

echo "\nInvalid scores\n";
echo 'Score above 100: ' . show($record->addScore('DCIT 203', 105)) . "\n";
echo 'Duplicate course: ' . show($record->addScore('DCIT 201', 90)) . "\n";
echo 'Bad course code: ' . show($record->addScore('dcit201', 70)) . "\n";

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";

echo "\nGrades\n";
foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'DCIT 205'] as $code) {
    echo "$code: {$record->getGrade($code)}\n";
}

echo "\nCases that should fail\n";
try {
    new StudentRecord('123', 'Daniel Gyasi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    echo $record->scores['DCIT 201'];
} catch (Error $e) {
    echo "Private scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Readonly ID: {$e->getMessage()}\n";
}