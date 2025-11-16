<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "students";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

for ($i = 1; $i <= 100; $i++) {
    $name = "Student $i";
    $roll = "MKCS2024-".$i;
    $dob = "2005-01-".($i % 28 + 1);
    $hobby = "Hobby $i";

    $sql = "INSERT INTO student_info (name, roll_number, dob, hobby)
            VALUES ('$name', '$roll', '$dob', '$hobby')";
    $conn->query($sql);
}

echo "100 records inserted successfully!";
$conn->close();
?>
