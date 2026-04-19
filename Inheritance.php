<?php
class Person {
    public $name;

    public function showName() {
        echo "Name: $this->name <br>";
    }
}

class Student extends Person {
    public $course;

    public function showCourse() {
        echo "Course: $this->course <br>";
    }
}

$s = new Student();
$s->name = "Karim";
$s->course = "CSE";

$s->showName();
$s->showCourse();
?>

<!-- Code Reuse
One class extends another
Reuse parent properties & methods -->