<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 4: Abstraction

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

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\n" . $this->stamp($this->date)
            . "\nTotal records: " . $count;
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatHeader([])
                . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}
