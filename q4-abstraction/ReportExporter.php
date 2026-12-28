<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

// getFileExtension() is not written here, so each subclass must supply it
abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count | " . $this->stamp($this->date);
    }

    // final: the order header, rows, footer is the same for every format
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export');
        }

        $lines = [];
        $lines[] = $this->formatHeader(array_keys($rows[0])); // column names
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
