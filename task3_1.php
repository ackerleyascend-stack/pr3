<?php
declare(strict_types=1);

// Трейт удобнее наследования: сервисы не связаны отношением "является",
// им нужна только общая функция, а место единственного родителя не занято.
trait LoggerTrait
{
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = '[' . date('Y-m-d H:i:s') . "] $message";
    }

    public function getLogs(): array { return $this->logs; }

    public function clearLogs(): void { $this->logs = []; }
}

class UserService
{
    use LoggerTrait;

    public function register(string $username): void
    {
        $this->log("Зарегистрирован пользователь $username");
    }
}

class OrderService
{
    use LoggerTrait;

    public function createOrder(int $orderId, float $total): void
    {
        $this->log("Создан заказ №$orderId на сумму $total");
    }
}

$users = new UserService();
$orders = new OrderService();
$users->register('ivan');
$users->register('maria');
$orders->createOrder(1, 1500);
$orders->createOrder(2, 320.5);

print_r($users->getLogs());
print_r($orders->getLogs());

$users->clearLogs();
echo 'После очистки UserService:', PHP_EOL;
print_r($users->getLogs());
print_r($orders->getLogs());
