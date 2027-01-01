<?php
// Connects to the bracu_coop database (XAMPP default: user root, empty password)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bracu_coop";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else {
    mysqli_select_db($conn, $dbname);
    mysqli_set_charset($conn, "utf8mb4");   // names may be written in Bangla
}

// date() gives the date in Bangladesh on any computer (XAMPP's default is a European time zone)
date_default_timezone_set("Asia/Dhaka");
?>
