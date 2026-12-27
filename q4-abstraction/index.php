<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 4: Abstraction Testing

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

// Save an exportable report to a file
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    // Prevent directory traversal and unsafe filenames
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $basename)) {
        throw new InvalidArgumentException(
            "Invalid report filename."
        );
    }

    $filePath = $outputDirectory . '/'
        . $basename . '.' . $e->getFileExtension();

    $result = file_put_contents($filePath, $e->export($rows));

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}

echo "========================================\n";
echo "         REPORT EXPORTER SYSTEM\n";
echo "========================================\n\n";

// Student score records
$rows = [
    [
        'StudentID' => '22483354',
        'Name' => 'Ofei Alexander Kwasi',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'StudentID' => '22483355',
        'Name' => 'John Mensah',
        'Course' => 'DCIT 201',
        'Score' => 76
    ],
    [
        'StudentID' => '22483356',
        'Name' => 'Mary Owusu',
        'Course' => 'DCIT 201',
        'Score' => 92
    ]
];

// Create exporter objects
$csvExporter = new CsvExporter(
    "DCIT 201 Student Scores",
    date('Y-m-d')
);

$markdownExporter = new MarkdownExporter(
    "DCIT 201 Student Scores",
    date('Y-m-d')
);

// CSV export
echo "CSV REPORT\n";
echo "----------\n";

$csvReport = $csvExporter->export($rows);
echo $csvReport . "\n";

// Markdown export
echo "MARKDOWN REPORT\n";
echo "---------------\n";

$markdownReport = $markdownExporter->export($rows);
echo $markdownReport . "\n";

// Save reports
echo "SAVING REPORTS\n";
echo "--------------\n";

$csvPath = saveReport(
    $csvExporter,
    $rows,
    "student_scores"
);

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student_scores"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n\n";

// Test abstract class instantiation
echo "ABSTRACTION TEST\n";
echo "----------------\n";

try {
    $report = new ReportExporter(
        "Test Report",
        date('Y-m-d')
    );
} catch (Error $e) {
    echo "Abstract class instantiation rejected: "
        . $e->getMessage() . "\n";
}

echo "\n========================================\n";
echo "            END OF TESTING\n";
echo "========================================\n";
