<?php
// Name: Daniel Gyasi | Student ID: 22442417 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Daniel Gyasi', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Student' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 78],
    ['Student' => 'Kofi Boateng', 'Course' => 'DCIT 201', 'Score' => 66],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}