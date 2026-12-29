<?php
declare(strict_types=1);
// Thaddeus Tagoe | 22487349 | Question 2
class Product
{
    public function __construct(protected string $name, protected float $price, private string $sku) {}
    final public function getSku(): string { return $this->sku; }
    public function getPrice(): float { return $this->price; }
    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->getSku(), $this->price);
    }
    public function applyDiscount(float $percent): void
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be from 0 to 100.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        self::checkDate($expiryDate);
    }
    private static function checkDate(string $date): void
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException('Expected a real Y-m-d date.');
        }
    }
    public function isExpired(string $today): bool
    {
        self::checkDate($today);
        return $today > $this->expiryDate;
    }
    public function getSummary(): string { return parent::getSummary() . ' | expires ' . $this->expiryDate; }
}
class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
    }
    public function getSummary(): string { return parent::getSummary() . " | warranty: $this->warrantyMonths months"; }
}
class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGB)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }
    public function getSummary(): string { return parent::getSummary() . " | storage: $this->storageGB GB"; }
}
