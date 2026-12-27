<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 4: Abstraction

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace(
                '"',
                '""',
                (string) $value
            ),
            array_values($row)
        );

        return '"' . implode('","', $values) . '"' . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
