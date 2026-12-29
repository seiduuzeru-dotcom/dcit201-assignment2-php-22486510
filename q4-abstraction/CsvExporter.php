<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $headers): string
    {
        return implode(",", $headers) . "\n";
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            array_values($row)
        );

        return implode(",", $values) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}