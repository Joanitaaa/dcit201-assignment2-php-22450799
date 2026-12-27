<?php
declare(strict_types=1);
// Name: Khadijatu Joanita Alhassan | Student ID: 22450799 | Question 1

class StudentRecord {
    private array $scores = [];
    public function __construct(public readonly string $studentId, private string $name) {
        if (!preg_match('/^\d{8}$/', $studentId)) throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        $this->setName($name);
    }
    public function setName(string $name): void {
        $name = trim($name);
        if ($name === '') throw new InvalidArgumentException("Name cannot be empty.");
        $this->name = $name;
    }
    public function getName(): string { return $this->name; }
    public function addScore(string $courseCode, float $score): bool {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) || $score < 0 || $score > 100 || isset($this->scores[$courseCode])) return false;
        $this->scores[$courseCode] = $score;
        return true;
    }
    public function getScore(string $courseCode): ?float { return $this->scores[$courseCode] ?? null; }
    public function getCourseCount(): int { return count($this->scores); }
    public function getAverage(): float { return $this->scores === [] ? 0.0 : round(array_sum($this->scores) / count($this->scores), 2); }
    public function getGrade(string $courseCode): string {
        $score = $this->getScore($courseCode);
        if ($score === null) return "N/A";
        return match (true) {
            $score >= 80 => "A", $score >= 75 => "B+", $score >= 70 => "B",
            $score >= 65 => "C+", $score >= 60 => "C", $score >= 55 => "D+",
            $score >= 50 => "D", $score >= 45 => "E", default => "F"
        };
    }
}

echo "Q1: STUDENT ACADEMIC RECORD\n";
$r = new StudentRecord("22450799", "Khadijatu Joanita Alhassan");
echo "Name: {$r->getName()} | ID: {$r->studentId}\n";
echo "Add DCIT 201 (82): " . ($r->addScore("DCIT 201", 82) ? "Accepted" : "Rejected") . "\n";
echo "Add MATH 121 (76): " . ($r->addScore("MATH 121", 76) ? "Accepted" : "Rejected") . "\n";
echo "Add STAT 111 (68): " . ($r->addScore("STAT 111", 68) ? "Accepted" : "Rejected") . "\n";
echo "Above 100: " . ($r->addScore("DCIT 102", 101) ? "Accepted" : "Rejected") . "\n";
echo "Duplicate: " . ($r->addScore("DCIT 201", 90) ? "Accepted" : "Rejected") . "\n";
echo "Bad code: " . ($r->addScore("dcit201", 70) ? "Accepted" : "Rejected") . "\n";
echo "Average: " . number_format($r->getAverage(), 2) . "\n";
echo "Grades: DCIT 201={$r->getGrade("DCIT 201")}, MATH 121={$r->getGrade("MATH 121")}, missing={$r->getGrade("DCIT 104")}\n";
try { $r->setName(" "); } catch (InvalidArgumentException $e) { echo "Empty name rejected: {$e->getMessage()}\n"; }
try { echo $r->scores; } catch (Error $e) { echo "Private scores protected: cannot access outside class.\n"; }
try { $r->studentId = "12345678"; } catch (Error $e) { echo "Readonly ID protected: cannot modify after initialization.\n"; }
