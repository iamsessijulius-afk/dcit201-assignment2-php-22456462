<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 4: Abstraction (Report Exporters) - test program

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student_id' => '10987654', 'name' => 'Ama Mensah', 'score' => 85],
    ['student_id' => '10876543', 'name' => 'Kofi Boateng', 'score' => 72],
    ['student_id' => '10765432', 'name' => 'Efua Quaye', 'score' => 64],
];

$title = 'DCIT 201 Lab 1 Scores';
$date = '2026-12-27';

$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '--- ' . get_class($exporter) . ' ---' . PHP_EOL;
    echo $exporter->export($rows);
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab1-scores') . PHP_EOL;
}

echo '--- Errors caught ---' . PHP_EOL;
try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo 'Abstract class: ' . $e->getMessage() . PHP_EOL;
}

try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo 'Empty report: ' . $e->getMessage() . PHP_EOL;
}
