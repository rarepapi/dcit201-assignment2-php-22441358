<?php
declare(strict_types=1);
// Name: Samuel Adriel Papa Nii Tettey | Student ID: 22441358 | Question 4

require __DIR__ . '/Exporters.php';
$rows = [['Student'=>'Ama','Score'=>82],['Student'=>'Kojo','Score'=>76],['Student'=>'Esi','Score'=>68]];
foreach ([new CsvExporter('Lab Scores','2026-12-28'), new MarkdownExporter('Lab Scores','2026-12-28')] as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved: ' . saveReport($exporter,$rows,'lab-scores') . PHP_EOL;
}

