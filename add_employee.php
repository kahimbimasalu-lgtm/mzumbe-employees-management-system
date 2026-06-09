<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>

<h2>Add New Employee</h2>

<form action="save_employee.php" method="POST">

    <label>Full Name:</label><br>
    <input type="text" name="full_name" required>
    <br><br>

    <label>Gender:</label><br>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>
    <br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone">
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email">
    <br><br>

    <label>Department:</label><br>
    <input type="text" name="department">
    <br><br>

    <label>Salary:</label><br>
    <input type="number" name="salary" step="0.01">
    <br><br>

    <input type="submit" value="Save Employee">

</form>

<br>
<a href="view_employees.php">View Employees</a>

</body>
</html>