<?php
declare(strict_types=1);

interface ReportFormatterInterface
{
    public function format(array $data): string;
}

interface ReportHeaderInterface
{
    public const SEPARATOR = '------------------------------';
    public function getHeader(): string;
}

class HtmlFormatter implements ReportFormatterInterface
{
    public function format(array $data): string
    {
        $items = array_map(fn($item): string => '<li>' . htmlspecialchars((string) $item) . '</li>', $data);
        return '<ul>' . implode('', $items) . '</ul>';
    }
}

class CsvFormatter implements ReportFormatterInterface
{
    public function format(array $data): string
    {
        return implode(';', $data);
    }
}

class SalesReport implements ReportFormatterInterface, ReportHeaderInterface
{

    public function __construct(private array $sales) {}

    public function getSales(): array { return $this->sales; }

    public function getHeader(): string { return 'Отчёт о продажах за текущий период'; }

    public function format(array $data): string
    {
        $lines = [];
        foreach ($data as $product => $sum) {
            $lines[] = "Продукт: $product — сумма: $sum руб.";
        }
        return implode(PHP_EOL, $lines);
    }
}

// Интерфейс форматтера не отдаёт данные, поэтому они берутся у SalesReport
function renderReport(ReportFormatterInterface $report): void
{
    $data = $report instanceof SalesReport ? $report->getSales() : ['Пример 1', 'Пример 2'];
    echo $report->format($data), PHP_EOL;
}

function printHeader(ReportHeaderInterface $report): void
{
    echo $report->getHeader(), PHP_EOL, $report::SEPARATOR, PHP_EOL;
}

$report = new SalesReport(['Книга' => 5000, 'Ручка' => 700]);
printHeader($report);
renderReport($report);
echo ReportHeaderInterface::SEPARATOR, PHP_EOL;
renderReport(new HtmlFormatter());
renderReport(new CsvFormatter());
