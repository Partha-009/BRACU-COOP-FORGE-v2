<?php
// Feature 7: Application tracker, saves Hired or Rejected (Owner: Minhajul Ahmed Pranto)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

// Only these two answers are allowed
if (!isset($_POST['student_id']) || !isset($_POST['job_id']) || !isset($_POST['action'])
    || ($_POST['action'] != "Hired" && $_POST['action'] != "Rejected")) {
    header("Location: applicants.php");
    exit();
}

$employer = $_SESSION['user_id'];
$student  = mysqli_real_escape_string($conn, $_POST['student_id']);
$job      = mysqli_real_escape_string($conn, $_POST['job_id']);
$action   = $_POST['action'];

// The job must belong to this employer. A form can be edited in the browser, so check here.
$check = "SELECT job_id FROM job_listing WHERE job_id = '$job' AND employer_id = '$employer'";
if (mysqli_num_rows(mysqli_query($conn, $check)) == 0) {
    header("Location: applicants.php");
    exit();
}

// An answer is final: only a Pending application can change
$sql = "UPDATE application SET status = '$action'
        WHERE student_id = '$student' AND job_id = '$job' AND status = 'Pending'";
mysqli_query($conn, $sql);

if (mysqli_affected_rows($conn) == 1) {
    header("Location: applicants.php?done=" . $action);
}
else {
    header("Location: applicants.php");
}
exit();
?>
