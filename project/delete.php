<?php
include 'config/Database.php';
include 'classes/Student.php';

$db = (new Database())->connect();
$student = new Student($db);

$student->id = $_GET['id'];

if($student->delete()) {
    header("Location: index.php");
}
?>