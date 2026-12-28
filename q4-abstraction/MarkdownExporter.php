<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        // Markdown needs a line of dashes under the column names
        $dashes = array_fill(0, count($columns), '---');

        return '# ' . $this->title . "\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($dashes);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // The blank line ends the table, so the footer is not read as another row
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
