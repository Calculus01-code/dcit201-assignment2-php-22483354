<?php
declare(strict_types=1);

// Name: [Your Full Name]
// Student ID: 22483354
// Question 1: Encapsulation - Testing Program

require_once 'StudentRecord.php';

echo "========================================\n";
echo "   STUDENT ACADEMIC RECORD SYSTEM\n";
echo "========================================\n\n";

$record = new StudentRecord("22483354", "Abdullah");

echo "Student Information\n";
echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

echo "ADDING COURSE SCORES\n";

echo "DCIT 201 (85): ";
var_export($record->addScore("DCIT 201", 85.0));
echo "\n";

echo "STAT 111 (77.5): ";
var_export($record->addScore("STAT 111", 77.5));
echo "\n";

echo "MATH 121 (68): ";
var_export($record->addScore("MATH 121", 68.0));
echo "\n\n";

echo "TESTING INVALID SCORES\n";

echo "Score above 100: ";
var_export($record->addScore("DCIT 202", 105.0));
echo " (Rejected)\n";

echo "Duplicate course DCIT 201: ";
var_export($record->addScore("DCIT 201", 90.0));
echo " (Rejected)\n";

echo "Bad course code dcit 203: ";
var_export($record->addScore("dcit 203", 80.0));
echo " (Rejected)\n\n";

echo "ACADEMIC STATISTICS\n";
echo "Course Count: " . $record->getCourseCount() . "\n";
echo "Average Score: " . number_format($record->getAverage(), 2) . "\n\n";

echo "COURSE GRADES\n";
echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "STAT 111: " . $record->getGrade("STAT 111") . "\n";
echo "MATH 121: " . $record->getGrade("MATH 121") . "\n";
echo "DCIT 299: " . $record->getGrade("DCIT 299") . "\n\n";

echo "TESTING ENCAPSULATION\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo "Private scores protected: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly student ID protected: " . $e->getMessage() . "\n";
}

try {
    $invalidRecord = new StudentRecord("1234", "John");
} catch (InvalidArgumentException $e) {
    echo "Invalid student ID rejected: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";
echo "       END OF TESTING\n";
echo "========================================\n";
