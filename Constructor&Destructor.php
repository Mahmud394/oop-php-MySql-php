<?php
class User {
    public $name;

    function __construct($name) {
        $this->name = $name;
        echo "Object created for $name <br>";
    }

    function __destruct() {
        echo "Object destroyed for $this->name <br>";
    }
}

$u1 = new User("Rahim");
?>