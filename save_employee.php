<?php
include 'db.php';

$full_name = $_POST['full_name'];
$gender = $_POST['gender'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$department = $_POST['department'];
$salary = $_POST['salary'];

$sql = "INSERT INTO employees
(full_name, gender, phone, email, department, salary)
VALUES
('$full_name', '$gender', '$phone', '$email', '$department', '$salary')";

$result = $conn->query($sql);

if ($result) {
    header("Location: view_employees.php");
    exit();
} else {
    die("SQL Error: " . $conn->error);
}

$conn->close();
?>