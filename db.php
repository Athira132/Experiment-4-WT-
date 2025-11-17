<?php
$host = "localhost";   // your MySQL server
$user = "root";        // your MySQL username
$pass = "Anu@2003";            // your MySQL password
$dbname = "wtanexp3";  // database you created

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
