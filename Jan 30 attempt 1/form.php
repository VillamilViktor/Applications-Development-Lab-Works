<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php
session_start();

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $firstName = $_POST['firstName'];
    $lastName  = $_POST['lastName'];
    $school    = $_POST['school'];
    $course    = $_POST['course'];
    $yrlvl     = $_POST['yrlvl'];
    $bading      = $_POST['bading'];

    // include ALL fields in the student array
    $student = [
        "firstName" => $firstName,
        "lastName"  => $lastName,
        "school"    => $school,
        "course"    => $course,
        "yrlvl"     => $yrlvl,
        "bading"      => $bading
    ];

    $_SESSION['students'][] = $student;
}
?>

<form action="" method="POST">
    <label for="firstName">First Name</label>
    <input type="text" name="firstName" id="firstName">

    <label for="lastName">Last Name</label>
    <input type="text" name="lastName" id="lastName">

    <label for="school">School</label>
    <input type="text" name="school" id="school">

    <label for="course">Course</label>
    <input type="text" name="course" id="course">

    <label for="yrlvl">Year Level</label>
    <input type="text" name="yrlvl" id="yrlvl">

    <label for="bading">Bding</label>
    <input type="radio" name="bading" is="bading">
    <input type="radio" name="bading" is="bading">

    <input type="submit" value="Submit">
</form>

<table border="1">
    <tr>
        <th>First Name</th>
        <th>Last Name</th>
        <th>School</th>
        <th>Course</th>
        <th>Year Level</th>
        <th>bading</th>
    </tr>

<?php foreach ($_SESSION['students'] as $student) { ?>
    <tr>
        <td><?php echo $student['firstName']; ?></td>
        <td><?php echo $student['lastName']; ?></td>
        <td><?php echo $student['school']; ?></td>
        <td><?php echo $student['course']; ?></td>
        <td><?php echo $student['yrlvl']; ?></td>
        <td><?php echo $student['bading']; ?></td>
    </tr>
<?php } ?>

</table>

</body>
</html>
