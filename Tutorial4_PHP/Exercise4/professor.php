// lina hachelef A4

<?php
// Start the session to access user information
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Page</title>
</head>
<body>

    <h1>Welcome Professor!</h1>

    <!-- Display the professor's username -->
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>

    <p>You are logged in as a professor.</p>

    <!-- Link to return to the login page -->
    <a href="login.php">Back to Login</a>

</body>
</html>

<?php
/*
   
    Display a welcome page for users who log in successfully with the professor role.
*/
?>
