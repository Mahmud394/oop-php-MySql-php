<?php
class BankAccount {
    private $balance;

    public function setBalance($amount) {
        if ($amount > 0) {
            $this->balance = $amount;
        }
    }

    public function getBalance() {
        return $this->balance;
    }
}

$acc = new BankAccount();
$acc->setBalance(5000);
echo "Balance: " . $acc->getBalance();
?>

<!-- Data Hiding, private/protected + getter/setter -->
 <!-- Protects data from direct access -->