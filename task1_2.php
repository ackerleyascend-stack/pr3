<?php
declare(strict_types=1);

// Employee нельзя создать напрямую: класс абстрактный,
// метод calculateSalary() не имеет реализации.
abstract class Employee
{
    public function __construct(protected string $name, protected float $baseSalary) {}

    abstract public function calculateSalary(): float;

    public function getName(): string
    {
        return $this->name;
    }
}

class Manager extends Employee
{
    public function calculateSalary(): float { return $this->baseSalary * 1.2; }
}

class Developer extends Employee
{
    private int $overtimeHours = 0;

    public function setOvertimeHours(int $hours): void { $this->overtimeHours = $hours; }

    public function calculateSalary(): float { return $this->baseSalary + $this->overtimeHours * 500; }
}

class Intern extends Employee
{
    public function calculateSalary(): float { return $this->baseSalary * 0.5; }
}

function printPayroll(array $employees): void
{
    $total = 0.0;
    echo 'Имя — Зарплата', PHP_EOL;
    foreach ($employees as $e) {
        echo "{$e->getName()} — {$e->calculateSalary()}", PHP_EOL;
        $total += $e->calculateSalary();
    }
    echo "Фонд оплаты труда: $total", PHP_EOL;
}

$dev = new Developer('Иван', 100000);
$dev->setOvertimeHours(10);
printPayroll([new Manager('Анна', 90000), $dev, new Intern('Олег', 40000)]);
