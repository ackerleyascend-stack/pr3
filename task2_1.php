<?php
declare(strict_types=1);

interface PaymentInterface
{
    public function pay(float $amount): bool;
    public function refund(float $amount): bool;
    public function getMethodName(): string;
}

class CreditCard implements PaymentInterface
{
    public function __construct(private float $limit) {}
    public function pay(float $amount): bool { return $amount <= $this->limit; }
    public function refund(float $amount): bool { return true; }
    public function getMethodName(): string { return 'Банковская карта'; }
}

class PayPal implements PaymentInterface
{
    public function __construct(private float $balance) {}

    public function pay(float $amount): bool
    {
        if ($amount > $this->balance) {
            return false;
        }
        $this->balance -= $amount;
        return true;
    }

    public function refund(float $amount): bool
    {
        $this->balance += $amount;
        return true;
    }

    public function getMethodName(): string { return 'PayPal'; }
}

class Cash implements PaymentInterface
{
    public function pay(float $amount): bool { return true; }
    public function refund(float $amount): bool { return true; }
    public function getMethodName(): string { return 'Наличные'; }
}

function checkout(PaymentInterface $method, float $amount): void
{
    $result = $method->pay($amount) ? 'успешно' : 'отклонено';
    echo "{$method->getMethodName()}: оплата $amount — $result", PHP_EOL;
}

$card = new CreditCard(5000);
checkout($card, 3000);
checkout($card, 7000);

$paypal = new PayPal(1000);
checkout($paypal, 800);
checkout($paypal, 800);
$paypal->refund(800);
checkout($paypal, 800);

// По условию наличные всегда успешны, поэтому неуспешной оплаты у Cash не бывает
checkout(new Cash(), 100);
checkout(new Cash(), 1000000);
