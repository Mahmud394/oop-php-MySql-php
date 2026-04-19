<!-- Method Overriding -->

<?php
class Animal {
    public function sound() {
        echo "Animal makes sound <br>";
    }
}

class Dog extends Animal {
    public function sound() {
        echo "Dog barks <br>";
    }
}

class Cat extends Animal {
    public function sound() {
        echo "Cat meows <br>";
    }
}

$a = new Animal();
$d = new Dog();
$c = new Cat();

$a->sound();
$d->sound();
$c->sound();
?>

<!-- Many Forms
Same method name, different behavior
Same function, different output -->