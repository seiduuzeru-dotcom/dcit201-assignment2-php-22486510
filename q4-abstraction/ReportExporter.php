<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $headers): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $recordCount): string
    {
        return "\nTotal Records: " . $recordCount
            . "\n" . $this->stamp();
    }

    final public function export(array $records): string
    {
        if (empty($records)) {
            return $this->title . "\n"
                . "Date: " . $this->date
                . $this->formatFooter(0);
        }

        $headers = array_keys($records[0]);

        $output = $this->title . "\n";
        $output .= "Date: " . $this->date . "\n\n";

        $output .= $this->formatHeader($headers);

        foreach ($records as $record) {
            $output .= $this->formatRow($record);
        }

        $output .= $this->formatFooter(count($records));

        return $output;
    }

    public function saveReport(array $records): string
    {
        $folder = __DIR__ . '/output';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = $folder . '/report.' . $this->getFileExtension();

        file_put_contents($filename, $this->export($records));

        return $filename;
    }
}