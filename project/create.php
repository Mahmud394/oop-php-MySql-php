<?php
include 'config/Database.php';
include 'classes/Student.php';

$db = (new Database())->connect();
$student = new Student($db);

if($_POST) {
    $student->name = $_POST['name'];
    $student->email = $_POST['email'];
    $student->course = $_POST['course'];

    if($student->create()) {
        header("Location: index.php");
    }
}
?>

<h2>Add Student</h2>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Course: <input type="text" name="course"><br><br>
    <button type="submit">Save</button>
</form>