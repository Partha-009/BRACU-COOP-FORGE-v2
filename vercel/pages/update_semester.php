<?php
// Feature 6: Semester management, opens or closes a semester (Owner: Partha Chakraborty)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['id']) || !isset($_POST['status'])
    || ($_POST['status'] != "Open" && $_POST['status'] != "Closed")) {
    header("Location: semesters.php");
    exit();
}

$id     = mysqli_real_escape_string($conn, $_POST['id']);
$status = $_POST['status'];

// Only one semester may be open, so the "one job type per semester" rule is always clear
if ($status == "Open") {
    $check = "SELECT semester_id FROM semester WHERE status = 'Open' AND semester_id <> '$id'";
    if (mysqli_num_rows(mysqli_query($conn, $check)) != 0) {
        header("Location: semesters.php?error=open");
        exit();
    }
}

$sql = "UPDATE semester SET status = '$status' WHERE semester_id = '$id'";
mysqli_query($conn, $sql);

// No row changes if the semester does not exist or already had this status
if (mysqli_affected_rows($conn) != 1) {
    header("Location: semesters.php");
}
elseif ($status == "Open") {
    header("Location: semesters.php?done=opened");
}
else {
    header("Location: semesters.php?done=closed");
}
exit();
?>
