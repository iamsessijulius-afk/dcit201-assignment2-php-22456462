<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 1: Encapsulation (Student Academic Record) - test program

require_once __DIR__ . '/StudentRecord.php';

// Prints true or false as a word
function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo 'Name (trimmed): [' . $record->getName() . ']' . PHP_EOL;
echo 'Student ID: ' . $record->studentId . PHP_EOL; // reading is allowed
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

echo '--- Valid scores ---' . PHP_EOL;
show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('DCIT 203, 72.5', $record->addScore('DCIT 203', 72.5));
show('MATH 223, 58', $record->addScore('MATH 223', 58));
show('STAT 221, 40', $record->addScore('STAT 221', 40));

echo '--- Rejected scores ---' . PHP_EOL;
show('DCIT 205, 120 (above 100)', $record->addScore('DCIT 205', 120));
show('DCIT 205, -5 (below 0)', $record->addScore('DCIT 205', -5));
show('DCIT 201, 90 (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201, 70 (bad format)', $record->addScore('dcit201', 70));

echo '--- Results ---' . PHP_EOL;
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
echo 'Score in DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 221', 'DCIT 205'] as $code) {
    echo "Grade in $code: " . $record->getGrade($code) . PHP_EOL;
}

echo '--- Errors caught ---' . PHP_EOL;
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('1234', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID: ' . $e->getMessage() . PHP_EOL;
}

// The next two are thrown by PHP itself, as Error objects
try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Reading $scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Changing $studentId: ' . $e->getMessage() . PHP_EOL;
}
