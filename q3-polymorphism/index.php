<?php
declare(strict_types=1);
// Name: Khadijatu Joanita Alhassan | Student ID: 22450799 | Question 3

enum Network: string { case MTN = 'MTN'; case Telecel = 'Telecel'; case AirtelTigo = 'AirtelTigo'; }
interface PaymentMethod { public function getName(): string; public function getFee(float $amount): float; }
class MobileMoney implements PaymentMethod {
    public function __construct(private Network $network, private string $phone) {
        if (!preg_match('/^0\d{9}$/', $phone)) throw new InvalidArgumentException("Phone must be 10 digits starting with 0.");
    }
    public function getName(): string { return $this->network->value . " Mobile Money (" . $this->phone . ")"; }
    public function getFee(float $amount): float { return $amount * 0.01; }
}
class CardPayment implements PaymentMethod {
    private string $digits;
    public function __construct(string $cardNumber) {
        $this->digits = preg_replace('/\D/', '', $cardNumber);
        if (strlen($this->digits) < 4) throw new InvalidArgumentException("Card number must contain at least four digits.");
    }
    public function getName(): string { return "Card ending " . substr($this->digits, -4); }
    public function getFee(float $amount): float { return $amount * 0.025; }
}
class CashPayment implements PaymentMethod {
    public function getName(): string { return "Cash"; }
    public function getFee(float $amount): float { return 0.0; }
}
class BankTransfer implements PaymentMethod {
    public function __construct(private string $bankName) {}
    public function getName(): string { return "Bank Transfer (" . $this->bankName . ")"; }
    public function getFee(float $amount): float { return 3.50; }
}
function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    return sprintf("%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f", $method->getName(), $amount, $fee, $amount + $fee);
}

echo "Q3: CHECKOUT PAYMENT METHODS\n";
$methods = [new MobileMoney(Network::MTN, "0241234567"), new CardPayment("1234567812345678"), new CashPayment(), new BankTransfer("GCB Bank")];
$fees = 0.0;
foreach ($methods as $m) { echo checkout($m, 200) . "\n"; $fees += $m->getFee(200); }
echo "Total fees: GHS " . number_format($fees, 2) . "\n";
try { new MobileMoney(Network::Telecel, "12345"); } catch (InvalidArgumentException $e) { echo "Invalid mobile money rejected: {$e->getMessage()}\n"; }
