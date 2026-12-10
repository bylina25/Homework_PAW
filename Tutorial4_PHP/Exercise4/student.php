// louisa mostefai A4

<?php
// Start the session to access user information
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Page</title>
</head>
<body>

    <h1>Welcome Student!</h1>

    <!-- Display the student's username -->
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>

    <p>You are logged in as a student.</p>

    <!-- Link to return to the login page -->
    <a href="login.php">Back to Login</a>

</body>
</html>

<?php
/*
    Display a welcome page for users with the student role.
*/
?>
