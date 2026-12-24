<?php
// Evans Otoo | 22470962 | Question 4/abstruction

require_once __DIR__ . '/Exporters.php';

$rows = [
    ["ID" => "22470001", "Name" => "Ama Mensah", "Score" => 85],
    ["ID" => "22470002", "Name" => "Kofi Boateng", "Score" => 72],
    ["ID" => "22470003", "Name" => "Efua Quaye", "Score" => 64],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-24"),
    new MarkdownExporter("Lab Scores", "2026-12-24"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo "Saved: " . saveReport($exporter, $rows, "lab_scores") . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter("Lab Scores", "2026-12-24");
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}