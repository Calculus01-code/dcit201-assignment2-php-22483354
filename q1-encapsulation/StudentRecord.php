<?php
declare(strict_types=1);
// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 1: Encapsulation



class StudentRecord
{
    // Constructor property promotion
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

        $this->setName($name);
    }

    // Private storage for course scores
    private array $scores = [];

    // Set and validate student name
    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Student name cannot be empty."
            );
        }

        $this->name = $name;
    }

    // Retrieve student name
    public function getName(): string
    {
        return $this->name;
    }

    // Add a course score
    public function addScore(
        string $courseCode,
        float $score
    ): bool {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if (!is_finite($score) || $score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    // Retrieve a course score
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    // Count the number of courses
    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    // Calculate the average score
    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }

        return round(
            array_sum($this->scores) / count($this->scores),
            2
        );
    }

    // Determine the grade using a match expression
    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}
