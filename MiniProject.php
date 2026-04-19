<?php
abstract class Person {
    protected $name;

    function __construct($name) {
        $this->name = $name;
    }

    abstract function role();
}

// Inheritance + Polymorphism
class Student extends Person {
    public function role() {
        echo "$this->name is a Student <br>";
    }
}

class Teacher extends Person {
    public function role() {
        echo "$this->name is a Teacher <br>";
    }
}

// Encapsulation
class Course {
    private $courseName;

    public function setCourse($name) {
        $this->courseName = $name;
    }

    public function getCourse() {
        return $this->courseName;
    }
}

// Using everything
$s = new Student("Mahmud");
$t = new Teacher("Rahim");

$s->role();
$t->role();

$c = new Course();
$c->setCourse("PHP OOP");

echo "Course: " . $c->getCourse();
?>