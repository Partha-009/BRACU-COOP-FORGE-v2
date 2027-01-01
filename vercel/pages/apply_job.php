<?php
// Feature 5: Job application system (Owner: Partha Chakraborty)
// Checks every business rule with SQL before saving the application.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['job_id'])) {
    header("Location: jobs.php");
    exit();
}

$id  = $_SESSION['user_id'];
$job = mysqli_real_escape_string($conn, $_POST['job_id']);
$today = date("Y-m-d");

// Rule 1: a semester must be open
$sql1 = "SELECT semester_id FROM semester WHERE status = 'Open'";
$res1 = mysqli_query($conn, $sql1);
if (mysqli_num_rows($res1) == 0) {
    header("Location: jobs.php?error=closed");
    exit();
}
$sem = mysqli_fetch_assoc($res1)['semester_id'];

// Rule 2: the job must exist and be approved by an admin (business rule 3)
$sql2 = "SELECT j.job_type, j.department, t.min_cgpa
         FROM job_listing j
         LEFT JOIN primary_job p ON j.job_id = p.job_id
         LEFT JOIN tier t ON p.tier_no = t.tier_no
         WHERE j.job_id = '$job' AND j.status = 'Approved'";
$res2 = mysqli_query($conn, $sql2);
if (mysqli_num_rows($res2) == 0) {
    header("Location: jobs.php?error=notfound");
    exit();
}
$info = mysqli_fetch_assoc($res2);

// Rule 3: no second application to the same job
$sql3 = "SELECT job_id FROM application WHERE student_id = '$id' AND job_id = '$job'";
if (mysqli_num_rows(mysqli_query($conn, $sql3)) != 0) {
    header("Location: jobs.php?error=already");
    exit();
}

// Rules 4 and 5 (Primary jobs only): same department, and CGPA at least the tier minimum
if ($info['job_type'] == "Primary") {
    $sql4 = "SELECT student_id FROM student
             WHERE student_id = '$id' AND department = '" . $info['department'] . "'";
    if (mysqli_num_rows(mysqli_query($conn, $sql4)) == 0) {
        header("Location: jobs.php?error=dept");
        exit();
    }
    $sql5 = "SELECT student_id FROM student
             WHERE student_id = '$id' AND cgpa >= " . $info['min_cgpa'];
    if (mysqli_num_rows(mysqli_query($conn, $sql5)) == 0) {
        header("Location: jobs.php?error=cgpa");
        exit();
    }
}

// Rule 6: only one job type per semester (rejected applications do not count)
$type = $info['job_type'];
$sql6 = "SELECT a.job_id FROM application a
         INNER JOIN job_listing j ON a.job_id = j.job_id
         WHERE a.student_id = '$id' AND a.semester_id = '$sem'
           AND a.status <> 'Rejected' AND j.job_type <> '$type'";
if (mysqli_num_rows(mysqli_query($conn, $sql6)) != 0) {
    header("Location: jobs.php?error=type");
    exit();
}

// All rules passed: save the application
$sql7 = "INSERT INTO application VALUES ('$id', '$job', '$sem', '$today', 'Pending')";
try {
    $saved = mysqli_query($conn, $sql7);
}
catch (mysqli_sql_exception $e) {
    // The trigger check_application (database/bracu_coop.sql) refused the row
    $saved = false;
}

if ($saved) {
    header("Location: jobs.php?done=applied");
}
else {
    header("Location: jobs.php?error=failed");
}
exit();
?>
