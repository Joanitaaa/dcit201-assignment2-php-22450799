<?php
declare(strict_types=1);
// Name: Khadijatu Joanita Alhassan | Student ID: 22450799 | Question 4

interface Exportable { public function export(array $rows): string; public function getFileExtension(): string; }
trait Timestampable { public function stamp(string $date): string { return "Generated on " . $date; } }
abstract class ReportExporter implements Exportable {
    use Timestampable;
    public function __construct(protected string $title, protected string $date) {}
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string { return "Records: {$count}\n" . $this->stamp($this->date); }
    final public function export(array $rows): string {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) $lines[] = $this->formatRow($row);
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}
class CsvExporter extends ReportExporter {
    protected function formatHeader(array $columns): string { return implode(',', $columns); }
    protected function formatRow(array $row): string { return implode(',', array_map('strval', array_values($row))); }
    public function getFileExtension(): string { return "csv"; }
}
class MarkdownExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        return "# {$this->title}\n| " . implode(" | ", $columns) . " |\n| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
    }
    protected function formatRow(array $row): string { return "| " . implode(" | ", array_map('strval', array_values($row))) . " |"; }
    public function getFileExtension(): string { return "md"; }
}
function saveReport(Exportable $e, array $rows, string $basename): string {
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) throw new RuntimeException("Could not save report.");
    return "output/" . $basename . '.' . $e->getFileExtension();
}

$rows = [
    ["Student ID" => "22450799", "Name" => "Khadijatu Joanita Alhassan", "Course" => "DCIT 201", "Score" => 86],
    ["Student ID" => "22450798", "Name" => "Student Two", "Course" => "MATH 121", "Score" => 74],
    ["Student ID" => "22450797", "Name" => "Student Three", "Course" => "STAT 111", "Score" => 68],
];
echo "Q4: REPORT EXPORTERS\n";
$csv = new CsvExporter("Student Lab Scores", date('Y-m-d'));
$md = new MarkdownExporter("Student Lab Scores", date('Y-m-d'));
echo "\nCSV EXPORT\n" . $csv->export($rows) . "\n";
echo "\nMARKDOWN EXPORT\n" . $md->export($rows) . "\n";
echo "Saved CSV: " . saveReport($csv, $rows, "student_scores") . "\n";
echo "Saved Markdown: " . saveReport($md, $rows, "student_scores") . "\n";
try { new ReportExporter("test", date('Y-m-d')); } catch (Error $e) { echo "Abstract class cannot be instantiated.\n"; }
