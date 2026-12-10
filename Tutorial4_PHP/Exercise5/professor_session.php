// lina hachelef A4

<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Exercise4/login.php");
    exit();
}

// Check if the user is a professor
if ($_SESSION['role'] != 'prof') {
    echo "Access denied! You are not a professor.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>

    <h1>Professor Session</h1>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    <p>You have permission to access this page.</p>

</body>
</html>

<?php
/*
    Exercise 5 Objective:
    Protect the professor page using sessions.
    Only logged-in professors can access it.
*/
?>
