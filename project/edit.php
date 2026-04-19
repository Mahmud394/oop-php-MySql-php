<?php
include 'config/Database.php';
include 'classes/Student.php';

$db = (new Database())->connect();
$student = new Student($db);

$student->id = $_GET['id'];
$student->getSingle();

if($_POST) {
    $student->name = $_POST['name'];
    $student->email = $_POST['email'];
    $student->course = $_POST['course'];

    if($student->update()) {
        header("Location: index.php");
    }
}
?>

<h2>Edit Student</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?= $student->name ?>"><br><br>
    Email: <input type="email" name="email" value="<?= $student->email ?>"><br><br>
    Course: <input type="text" name="course" value="<?= $student->course ?>"><br><br>
    <button type="submit">Update</button>
</form>