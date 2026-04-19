<?php
interface Payment {
    public function pay($amount);
}

class Bkash implements Payment {
    public function pay($amount) {
        echo "Paid $amount via Bkash <br>";
    }
}

class Card implements Payment {
    public function pay($amount) {
        echo "Paid $amount via Card <br>";
    }
}

$p1 = new Bkash();
$p2 = new Card();

$p1->pay(1000);
$p2->pay(2000);
?>

<!-- Ensures structure (must implement methods) -->