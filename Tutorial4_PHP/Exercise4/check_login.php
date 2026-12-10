// bouchaita mohamed racem A1 
<?php
// Start the session
session_start();

// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "attendance");

// Get the entered username and password
$username = $_POST['username'];
$password = $_POST['password'];

// Search for the user
$sql = "SELECT * FROM user_account WHERE username='$username'";
$result = mysqli_query($conn, $sql);

// Check if the user exists
if ($user = mysqli_fetch_array($result)) {

    // Check the password
    if ($password == $user['password']) {

        // Store user information in the session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect according to the user's role
        if ($user['role'] == 'student') {
            header("Location: student.php");
        }
        elseif ($user['role'] == 'prof') {
            header("Location: professor.php");
        }
        elseif ($user['role'] == 'admin') {
            header("Location: admin.php");
        }

        exit();

    } else {
        echo "Incorrect password!";
    }

} else {
    echo "User not found!";
}

/*
    
    Check the username and password, create a session and redirect the user according to their role.
*/
?>
