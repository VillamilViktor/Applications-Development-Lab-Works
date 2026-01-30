<?php
$students = [];

if($_SERVER['REAUEST_METHOD'] == 'POST'){

    $FirstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];

    $student = ["firstName" => $firstName, "lastName" => $lastName];

    $studnets[] = $student;

    var_dump($students);
}
include 'form.php';
?>