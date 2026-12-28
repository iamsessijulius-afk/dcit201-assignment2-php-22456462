<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 1: Encapsulation (Student Academic Record)

class StudentRecord
{
    private array $scores = []; // course code => score

    // Constructor property promotion: this declares and fills both properties
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits');
        }
        $this->setName($name); // reuse the trimming and empty-name check
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, a space, 3 digits. D stops $ from allowing a newline at the end
        if (preg_match('/^[A-Z]{4} [0-9]{3}$/D', $courseCode) !== 1) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false; // already added
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    // Returns null if the course has not been added
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0; // avoids dividing by zero
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        // match(true) returns the first line whose condition is true
        return match (true) {
            $score === null => 'N/A',
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
