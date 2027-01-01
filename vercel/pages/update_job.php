<?php
// Feature 4: Admin verification, saves the decision about a job listing (Owner: Partha Chakraborty)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

// Only these two answers are allowed
if (!isset($_POST['id']) || !isset($_POST['action'])
    || ($_POST['action'] != "Approved" && $_POST['action'] != "Rejected")) {
    header("Location: review_jobs.php");
    exit();
}

$id     = mysqli_real_escape_string($conn, $_POST['id']);
$action = $_POST['action'];
$admin  = $_SESSION['user_id'];
$today  = date("Y-m-d");

// Save the decision, which admin made it, and today's date
$sql = "UPDATE job_listing SET status = '$action', admin_id = '$admin', review_date = '$today'
        WHERE job_id = '$id' AND status = 'Pending'";
mysqli_query($conn, $sql);

// No row changes if this job was already checked (for example in another tab)
if (mysqli_affected_rows($conn) == 1) {
    header("Location: review_jobs.php?done=" . $action);
}
else {
    header("Location: review_jobs.php");
}
exit();
?>
