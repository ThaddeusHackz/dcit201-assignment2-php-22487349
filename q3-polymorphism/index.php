<?php
declare(strict_types=1);
// Thaddeus Tagoe | 22487349 | Question 3
 enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}
interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException('Phone must be ten digits starting with 0.');
        }
    }
    public function getName(): string { return $this->network->value . ' Mobile Money'; }
    public function getFee(float $amount): float { return round($amount * 0.01, 2); }
}
class CardPayment implements PaymentMethod
{
    private string $lastFour;
    public function __construct(string $cardNumber) { $this->lastFour = substr($cardNumber, -4); }
    public function getName(): string { return 'Card ending ' . $this->lastFour; }
    public function getFee(float $amount): float { return round($amount * 0.025, 2); }
}
class CashPayment implements PaymentMethod
{
    public function getName(): string { return 'Cash'; }
    public function getFee(float $amount): float { return 0.0; }
}
class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}
    public function getName(): string { return 'Bank transfer: ' . $this->bankName; }
    public function getFee(float $amount): float { return 3.50; }
}
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf('GHS %.2f | %s | fee GHS %.2f | total GHS %.2f', $amount, $method->getName(), $fee, $amount + $fee);
}
$methods = [new MobileMoney(Network::MTN, '0000000000'), new CardPayment('0000000000001234'), new CashPayment(), new BankTransfer('Campus Bank')];
$fees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200), PHP_EOL;
    $fees += $method->getFee(200);
}
printf("All fees: GHS %.2f\n", $fees);
try { new MobileMoney(Network::Telecel, '12345'); } catch (InvalidArgumentException $e) { echo $e->getMessage(), PHP_EOL; }
