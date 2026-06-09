<?php
include 'db.php';

$sql = "SELECT * FROM employees";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Employees</title>
    <style>
        table{
            border-collapse: collapse;
            width: 100%;
        }
        th, td{
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th{
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Employee List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Gender</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Department</th>
        <th>Salary</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['full_name']."</td>
                    <td>".$row['gender']."</td>
                    <td>".$row['phone']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['department']."</td>
                    <td>".$row['salary']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No employees found</td></tr>";
    }
    ?>

</table>

<br>
<a href="add_employee.php">Add New Employee</a>

</body>
</html>

<?php
$conn->close();
?>