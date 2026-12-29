<?php
declare(strict_types=1);
// Name: Samuel Adriel Papa Nii Tettey | Student ID: 2441358 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
trait Timestampable
{
    public function stamp(string $date): string { return "Generated on $date"; }
}
abstract class ReportExporter implements Exportable
{
    use Timestampable;
    public function __construct(protected string $title, protected string $date) {}
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string
    {
        return "$count records | " . $this->stamp($this->date);
    }
    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader($rows ? array_keys($rows[0]) : [])];
        foreach ($rows as $row) $lines[] = $this->formatRow($row);
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}
class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string { return 'csv'; }
    protected function formatHeader(array $columns): string { return $this->formatRow($columns); }
    protected function formatRow(array $row): string
    {
        return implode(',', array_map(static function ($value): string {
            $value = (string)$value;
            return strpbrk($value, ",\"\r\n") !== false ? '"' . str_replace('"', '""', $value) . '"' : $value;
        }, $row));
    }
}
class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string { return 'md'; }
    protected function formatHeader(array $columns): string
    {
        return '# ' . $this->title . "\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow(array_fill(0, count($columns), '---'));
    }
    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(static fn($v) => str_replace(["|", "\n"], ["\\|", " "], (string)$v), $row)) . ' |';
    }
}
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) throw new RuntimeException('Cannot create output folder.');
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) throw new RuntimeException('Cannot save report.');
    return $path;
}



