<?php
// Start a session (if not already started)
session_start();

include('connection.php');

// Process the submitted form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['email'];
    $password = $_POST['password'];

    // Protect against SQL injection (you should use prepared statements)
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    // Query to check if the user exists
    $sql = "SELECT * FROM users WHERE user_Email='$username' AND user_Password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Login successful, store user information in the session
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_name'] = $row['user_name'];
        $_SESSION['user_logged_in'] = true;

        // Redirect to a logged-in page
        header("Location: dashboard.php");
    } else {
        // Login failed, redirect to the login page with an error message
        header("Location: login.php?error=1");
    }
}

// Close the database connection
$conn->close();
?>
