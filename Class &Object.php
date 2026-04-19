<?php
class Student {
    public $name;
    public $email;

    public function showInfo() {
        echo "Name: $this->name <br>";
        echo "Email: $this->email <br>";
    }
}

// Object create
$s1 = new Student();
$s1->name = "Mahmud";
$s1->email = "mahmud@gmail.com";

$s1->showInfo();
?>