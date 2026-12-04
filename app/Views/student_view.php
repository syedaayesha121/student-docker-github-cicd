
<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
</head>
<body>

<h1>Student Management System</h1>

<h2>Add Student</h2>

<form method="post" action="<?= base_url('students/save') ?>">

    <label>Student Name:</label>
    <input type="text" name="name" placeholder="Enter Name" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email" placeholder="Enter Email" required>
    <br><br>

    <label>Class:</label>
    <input type="text" name="class" placeholder="Enter Class" required>
    <br><br>

    <button type="submit">Add Student</button>

</form>

</body>
</html>
