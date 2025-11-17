<?php
// 1. CONNECT TO DATABASE
$host = "localhost"; 
$user = "root";
$pass = "Anu@2003"; 
$db   = "wtanexp3";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// 2. GET FORM DATA (EXACT NAME MATCH WITH HTML)
$name       = $_POST['name'];
$password   = $_POST['password'];
$confirm_pw = $_POST['confirm_password'];
$email      = $_POST['email'];
$phone      = $_POST['phone'];
$sex        = $_POST['sex'];
$dob        = $_POST['dob_day'] . "-" . $_POST['dob_month'] . "-" . $_POST['dob_year'];
$languages  = isset($_POST['languages']) ? implode(", ", $_POST['languages']) : "";
$address    = $_POST['address'];

// 3. CHECK PASSWORD MATCH
if ($password !== $confirm_pw) {
    echo "<h3 style='color:red; text-align:center;'>Passwords do not match!</h3>";
    echo "<p style='text-align:center;'><a href='register.html'>Go Back</a></p>";
    exit;
}

// 4. CHECK IF EMAIL ALREADY EXISTS
$check_email = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $check_email);

if (mysqli_num_rows($result) > 0) {
    echo "<h3 style='color:red; text-align:center;'>Email already registered!</h3>";
    echo "<p style='text-align:center;'><a href='register.html'>Go Back</a></p>";
    exit;
}

// 5. HASH PASSWORD
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 6. INSERT DATA

$sql = "INSERT INTO users (name, email, password, phone, sex, dob, languages, address)
VALUES ('$name', '$email', '$password_hash', '$phone', '$sex', '$dob', '$languages', '$address')";

if (mysqli_query($conn, $sql)) {
    echo "<h3 style='color:green; text-align:center;'>Registration Successful!</h3>";
    echo "<p style='text-align:center;'><a href='login.html'>Go to Login</a></p>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
