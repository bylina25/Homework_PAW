// mohamed racem bouchaita A1 
<?php
// Start the session to access user information
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Page</title>
</head>
<body>

    <h1>Welcome Administrator!</h1>

    <!-- Display the administrator's username -->
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>

    <p>You are logged in as an administrator.</p>

    <!-- Link to return to the login page -->
    <a href="login.php">Back to Login</a>

</body>
</html>

<?php
/*

    Display a welcome page for users with the administrator role.
*/
?>
