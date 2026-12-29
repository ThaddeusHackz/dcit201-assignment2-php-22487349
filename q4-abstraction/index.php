<?php
declare(strict_types=1);
// Thaddeus Tagoe | 22487349 | Question 4
interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
trait Timestampable
{
    public function stamp(string $date): string { return 'Generated on ' . $date; }
}
abstract class ReportExporter implements Exportable
{
    use Timestampable;
    public function __construct(protected string $title, protected string $date) {}
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string
    {
        return "Records: $count; " . $this->stamp($this->date);
    }
    final public function export(array $rows): string
    {
        if ($rows === []) { return $this->formatFooter(0) . "\n"; }
        $columns = array_keys(reset($rows));
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $values = [];
            foreach ($columns as $column) { $values[] = $row[$column] ?? ''; }
            $lines[] = $this->formatRow($values);
        }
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
        $stream = fopen('php://memory', 'w+');
        fputcsv($stream, $row, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);
        return rtrim($line, "\r\n");
    }
}
class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string { return 'md'; }
    protected function formatHeader(array $columns): string
    {
        return "# $this->title\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow(array_fill(0, count($columns), '---'));
    }
    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $cell) { $cells[] = str_replace(['|', "\n"], ['\\|', '<br>'], (string)$cell); }
        return '| ' . implode(' | ', $cells) . ' |';
    }
    protected function formatFooter(int $count): string { return "\n" . parent::formatFooter($count); }
}
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir) && !mkdir($dir)) { throw new RuntimeException('Cannot create output directory.'); }
    $path = $dir . '/' . basename($basename) . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) { throw new RuntimeException('Cannot save report.'); }
    return $path;
}
$rows = [['Student' => 'Ama', 'Score' => 81], ['Student' => 'Kojo', 'Score' => 74], ['Student' => 'Efua', 'Score' => 90]];
foreach ([new CsvExporter('Lab scores', '2026-12-29'), new MarkdownExporter('Lab scores', '2026-12-29')] as $e) {
    echo $e->export($rows);
    echo 'Saved: output/', basename(saveReport($e, $rows, 'scores')), PHP_EOL;
}
try { new ReportExporter('Lab scores', '2026-12-29'); } catch (Error $e) { echo $e->getMessage(), PHP_EOL; }
