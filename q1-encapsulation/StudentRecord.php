<?php
declare(strict_types=1);

// Name: Samuel Adriel Papa Nii Tettey | Student ID: 22441358 | Question 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
        if (!preg_match('/^[0-9]{8}$/D', $studentId)) {
            throw new InvalidArgumentException('ID must contain exactly 8 digits.');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') throw new InvalidArgumentException('Name cannot be empty.');
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/D', $courseCode)
            || !is_finite($score) || $score < 0 || $score > 100
            || isset($this->scores[$courseCode])) return false;
        $this->scores[$courseCode] = $score;
        return true;
    }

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
        return $this->scores ? round(array_sum($this->scores) / count($this->scores), 2) : 0.0;
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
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
            default => 'F'
        };
    }
}

