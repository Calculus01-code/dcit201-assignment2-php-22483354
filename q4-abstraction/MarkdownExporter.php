<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 4: Abstraction

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "|";

        foreach ($columns as $column) {
            $output .= " --- |";
        }

        return $output . "\n";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(
            " | ",
            array_map(
                fn($value) => (string) $value,
                array_values($row)
            )
        ) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
