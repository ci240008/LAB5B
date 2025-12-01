<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>

<h2>Registration Form</h2>

<form action="register_process.php" method="post">
    Matric: <input type="text" name="matric" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Access Level:
    <select name="accessLevel" required>
        <option value="admin">Admin</option>
        <option value="user">User</option>
    </select><br><br>

    <button type="submit">Register</button>
</form>

<br>
<a href="login.php">Already have an account? Login here</a>

</body>
</html>