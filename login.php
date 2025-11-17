<?php
// Include DB connection
require 'db.php';

// Start session (optional)
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['login']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query user by email
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);
        
        // Verify hashed password
        if (password_verify($password, $row['password'])) {

            // Store session
            $_SESSION['user'] = $row['name'];

            echo "<h2 style='color:green; text-align:center;'>Login Successful! Welcome, " . $row['name'] . ".</h2>";
            echo "<p style='text-align:center;'><a href='dashboard.html'>Go to Dashboard</a></p>";

        } else {
            echo "<h2 style='color:red; text-align:center;'>Incorrect Password!</h2>";
            echo "<p style='text-align:center;'><a href='login.html'>Try Again</a></p>";
        }

    } else {
        echo "<h2 style='color:red; text-align:center;'>User not found!</h2>";
        echo "<p style='text-align:center;'><a href='register.html'>Register Here</a></p>";
    }
}

mysqli_close($conn);
?>
