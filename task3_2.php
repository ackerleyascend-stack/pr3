<?php
declare(strict_types=1);

trait JsonExportTrait
{
    public function export(): string
    {

        // get_object_vars внутри класса видит все свойства; у Product они все публичные
        return json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE);
    }

    public function getFormat(): string { return 'JSON'; }
}

trait XmlExportTrait
{
    public function export(): string
    {
        $xml = '<item>';
        foreach (get_object_vars($this) as $key => $value) {
            $xml .= "<$key>" . htmlspecialchars((string) $value, ENT_XML1) . "</$key>";
        }
        return $xml . '</item>';
    }

    public function getFormat(): string { return 'XML'; }
}

trait PriceTrait
{
    public function getPriceWithTax(float $tax): float
    {
        return $this->price * (1 + $tax);
    }
}

class Product
{
    use JsonExportTrait, XmlExportTrait, PriceTrait {
        JsonExportTrait::export insteadof XmlExportTrait;
        JsonExportTrait::getFormat insteadof XmlExportTrait;
        JsonExportTrait::getFormat as getJsonFormat;
        XmlExportTrait::export as exportToXml;
        XmlExportTrait::getFormat as getXmlFormat;
    }

    public function __construct(public string $name, public float $price) {}

    // Приоритет: метод класса > метод трейта > метод родителя.
    // Поэтому getFormat() вернёт "Product format", а не "JSON".
    public function getFormat(): string { return 'Product format'; }
}

$p = new Product('Ноутбук', 50000);
echo $p->export(), PHP_EOL;
echo $p->exportToXml(), PHP_EOL;
echo $p->getFormat(), PHP_EOL;
echo $p->getJsonFormat(), PHP_EOL;
echo $p->getXmlFormat(), PHP_EOL;
echo $p->getPriceWithTax(0.2), PHP_EOL;
