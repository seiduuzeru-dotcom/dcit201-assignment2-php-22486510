<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 4: Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

$records = [
    [
        "Student ID" => "22486510",
        "Name" => "Uzair Seidu",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "22486511",
        "Name" => "Abdul Rahman",
        "Course" => "DCIT 202",
        "Score" => 76
    ],
    [
        "Student ID" => "22486512",
        "Name" => "Ibrahim Sule",
        "Course" => "DCIT 203",
        "Score" => 68
    ]
];

echo "===== CSV REPORT =====\n";

$csvExporter = new CsvExporter("Student Results Report", date("Y-m-d"));

echo $csvExporter->export($records);

$csvFile = $csvExporter->saveReport($records);

echo "\nCSV saved to: " . $csvFile . "\n";

echo "\n===== MARKDOWN REPORT =====\n";

$markdownExporter = new MarkdownExporter(
    "Student Results Report",
    date("Y-m-d")
);

echo $markdownExporter->export($records);

$markdownFile = $markdownExporter->saveReport($records);

echo "\nMarkdown saved to: " . $markdownFile . "\n";

echo "\n===== EXPORT TESTS =====\n";

echo "CSV extension: " . $csvExporter->getFileExtension() . "\n";

echo "Markdown extension: " . $markdownExporter->getFileExtension() . "\n";

echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $test = new ReportExporter("Test Report", date("Y-m-d"));
} catch (Error $e) {
    echo "Error: Cannot instantiate an abstract class.\n";
}

echo "\n===== TESTING COMPLETED =====\n";