<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $headers): string
    {
        $output = "| " . implode(" | ", $headers) . " |\n";

        $output .= "|";

        foreach ($headers as $header) {
            $output .= " --- |";
        }

        return $output . "\n";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}