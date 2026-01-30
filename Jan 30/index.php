<?php
$fruits = ["apple", "Mango", "Banana"];

// typo fixed: $frutts → $fruits
echo $fruits[0];

// output
print_r($fruits);
echo "<br><br>";
var_dump($fruits);

// add value
array_push($fruits, "water melon");

// remove last value (array_pop only removes the last element)
array_pop($fruits);
?>

<ul>
<?php
for ($i = 0; $i < count($fruits); $i++) {
?>
    <li><?php echo $fruits[$i]; ?></li>
<?php } ?>
</ul>

<?php
$person = ["name" => "Gabriel", "age" => 20, "course" => "BSIT"]; // associative array
echo $person['name'];
?>

<?php
$students = [
    ['name' => 'Gabriel', 'age' => 21, 'course' => 'BSIT'],
    ['name' => 'Gabe', 'age' => 20, 'course' => 'BSIS'],
    ['name' => 'Riel', 'age' => 19, 'course' => 'BSCS'],
];

echo $students[0]['name'];

foreach ($students as $student) {
    echo $student['name'] . " " . $student['age'] . " " . $student['course'] . "<br>";
}
?>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Course</th>
    </tr>

<?php foreach ($students as $student) { ?>
    <tr>
        <td><?php echo $student['name']; ?></td>
        <td><?php echo $student['age']; ?></td>
        <td><?php echo $student['course']; ?></td>
    </tr>
<?php } ?>

</table>
