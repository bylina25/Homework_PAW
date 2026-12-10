// riad mounir afroun A1 
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h2>User Login</h2>

    <!-- Login form that sends data to check_login.php -->
    <form action="check_login.php" method="POST">

        <!-- Username field -->
        <label>Username:</label>
        <input type="text" name="username" required>
        <br><br>

        <!-- Password field -->
        <label>Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <!-- Submit button -->
        <input type="submit" value="Login">

    </form>

</body>
</html>

<!--
    Create a login form to collect the user's username and password for authentication.
-->

