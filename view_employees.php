<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mzumbe Employees Management System</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        h1 {
            text-align: center;
            color: darkgreen;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: darkgreen;
            color: white;
        }

        .add {
            text-align: center;
            margin: 20px;
        }

        .add a {
            text-decoration: none;
            background: green;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<h1>MZUMBE EMPLOYEES MANAGEMENT SYSTEM</h1>

<div class="add">
    <a href="add_employee.html">+ Add Employee</a>
</div>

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
$sql = "SELECT * FROM employees";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['employee_id']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['email']}</td>
                <td>{$row['department']}</td>
                <td>{$row['salary']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No employees found</td></tr>";
}
?>

</table>

</body>
</html>