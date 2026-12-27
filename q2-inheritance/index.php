<?php
declare(strict_types=1);
// Name: Khadijatu Joanita Alhassan | Student ID: 22450799 | Question 2

class Product {
    public function __construct(protected string $name, protected float $price, private string $sku) {}
    final public function getSku(): string { return $this->sku; }
    final public function getPrice(): float { return $this->price; }
    final public function getSummary(): string { return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price); }
    public function applyDiscount(float $percent): void {
        if ($percent < 0 || $percent > 100) throw new InvalidArgumentException("Discount must be between 0 and 100.");
        $this->price -= $this->price * $percent / 100;
    }
}
class FoodItem extends Product {
    public function __construct(string $name, float $price, string $sku, private string $expiryDate) {
        $d = DateTime::createFromFormat('!Y-m-d', $expiryDate);
        if (!$d || $d->format('Y-m-d') !== $expiryDate) throw new InvalidArgumentException("Expiry date must be Y-m-d.");
        parent::__construct($name, $price, $sku);
    }
    public function isExpired(string $today): bool { return $this->expiryDate < $today; }
    public function getSummary(): string { return parent::getSummary() . " | Expires: " . $this->expiryDate; }
}
class ElectronicItem extends Product {
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths) { parent::__construct($name, $price, $sku); }
    public function getSummary(): string { return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months"; }
}
class SmartPhone extends ElectronicItem {
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGB) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }
    public function getSummary(): string { return parent::getSummary() . " | Storage: {$this->storageGB}GB"; }
}

echo "Q2: CAMPUS SHOP PRODUCTS\n";
$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2026-10-01");
$milk = new FoodItem("Fresh Milk", 25.50, "FD-002", "2027-06-30");
$laptop = new ElectronicItem("Laptop", 4500, "EL-001", 24);
$phone = new SmartPhone("Smartphone", 3200, "PH-001", 12, 256);
foreach ([$rice, $milk, $laptop, $phone] as $p) echo $p->getSummary() . "\n";
$today = date('Y-m-d');
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";
$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . "\n";
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent: " . get_parent_class($phone) . "\n";
