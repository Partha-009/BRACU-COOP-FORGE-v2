<?php
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// A new login attempt always ends any earlier login first
session_unset();

if (isset($_POST['email']) && isset($_POST['password']) && isset($_POST['role'])) {

    // Clean the input so it cannot break the SQL query
    $e = mysqli_real_escape_string($conn, trim($_POST['email']));
    $p = mysqli_real_escape_string($conn, $_POST['password']);
    $r = $_POST['role'];

    if ($e == "" || $p == "") {
        header("Location: index.php?error=empty");
        exit();
    }

    // Each role has its own table
    if ($r == "student") {
        $sql = "SELECT student_id AS id, name, password, verify_status FROM student WHERE email = '$e' AND password = '$p'";
    }
    elseif ($r == "employer") {
        $sql = "SELECT employer_id AS id, name, password, verify_status FROM employer WHERE email = '$e' AND password = '$p'";
    }
    elseif ($r == "admin") {
        $sql = "SELECT admin_id AS id, name, password FROM admin WHERE email = '$e' AND password = '$p'";
    }
    else {
        header("Location: index.php?error=wrong");
        exit();
    }

    $row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

    // SQL treats 'abcd' and 'ABCD' as equal, so PHP compares the password once more, exactly
    if ($row && $row['password'] === $_POST['password']) {

        // Business rule: students and employers must be verified by an admin
        if ($r != "admin" && $row['verify_status'] == "Rejected") {
            header("Location: index.php?error=rejected");
            exit();
        }
        if ($r != "admin" && $row['verify_status'] != "Approved") {
            header("Location: index.php?error=pending");
            exit();
        }

        // Remember who logged in
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $r;

        header("Location: " . $r . "_dashboard.php");
        exit();
    }
    else {
        header("Location: index.php?error=wrong");
        exit();
    }
}
else {
    header("Location: index.php?error=empty");
    exit();
}
?>
