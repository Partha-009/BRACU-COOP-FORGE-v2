<?php
// Feature 4: Admin verification (Owner: Partha Chakraborty)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

if (isset($_POST['type']) && isset($_POST['id']) && isset($_POST['action'])) {

    $type   = $_POST['type'];
    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $action = $_POST['action'];
    $admin  = $_SESSION['user_id'];
    $today  = date("Y-m-d");

    // Only these two answers are allowed
    if ($action != "Approved" && $action != "Rejected") {
        header("Location: verify_users.php");
        exit();
    }

    // Save the decision, which admin made it, and today's date
    if ($type == "student") {
        $sql = "UPDATE student SET verify_status = '$action', admin_id = '$admin', verify_date = '$today'
                WHERE student_id = '$id' AND verify_status = 'Pending'";
    }
    elseif ($type == "employer") {
        $sql = "UPDATE employer SET verify_status = '$action', admin_id = '$admin', verify_date = '$today'
                WHERE employer_id = '$id' AND verify_status = 'Pending'";
    }
    else {
        header("Location: verify_users.php");
        exit();
    }

    mysqli_query($conn, $sql);
    // No row changes if this account was already checked (for example in another tab)
    if (mysqli_affected_rows($conn) == 1) {
        header("Location: verify_users.php?done=" . $action);
    }
    else {
        header("Location: verify_users.php");
    }
    exit();
}
else {
    header("Location: verify_users.php");
    exit();
}
?>
