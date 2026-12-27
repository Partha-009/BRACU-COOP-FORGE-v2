<?php
// Feature 8: In-app alerts, saves the form of send_alert.php (Owner: Minhajul Ahmed Pranto)
// Adds one row to the notification table for every ticked student.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in employer can send alerts
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['job_id']) || !isset($_POST['message'])
    || !isset($_POST['students']) || !is_array($_POST['students'])) {
    header("Location: send_alert.php?error=empty");
    exit();
}

// The employer comes from the session, not from the form, so nobody can send as another company
$employer = $_SESSION['user_id'];

// Browsers send a new line as 2 characters (\r\n). Make it 1, so the length matches the form's limit.
$text     = str_replace("\r\n", "\n", trim($_POST['message']));
$students = array_unique($_POST['students']);   // the same student is alerted only once

if ($_POST['job_id'] == "" || $text == "" || count($students) == 0) {
    header("Location: send_alert.php?error=empty");
    exit();
}
// notification.message is varchar(255)
if (mb_strlen($text, "UTF-8") > 255) {
    header("Location: send_alert.php?error=long");
    exit();
}

// Clean the input so it cannot break the SQL queries
$job     = mysqli_real_escape_string($conn, $_POST['job_id']);
$message = mysqli_real_escape_string($conn, $text);

// The job must belong to this employer and be approved by an admin.
// The form only lists such jobs, but a form can be edited in the browser, so check again.
$check = "SELECT job_id FROM job_listing
          WHERE job_id = '$job' AND employer_id = '$employer' AND status = 'Approved'";
if (mysqli_num_rows(mysqli_query($conn, $check)) == 0) {
    header("Location: send_alert.php?error=job");
    exit();
}

// Every chosen student must exist and be verified
foreach ($students as $student) {
    $sid = mysqli_real_escape_string($conn, $student);
    $check = "SELECT student_id FROM student WHERE student_id = '$sid' AND verify_status = 'Approved'";
    if (mysqli_num_rows(mysqli_query($conn, $check)) == 0) {
        header("Location: send_alert.php?error=student");
        exit();
    }
}

// Date and time in Bangladesh, wherever the server is
date_default_timezone_set("Asia/Dhaka");
$date = date("Y-m-d");
$time = date("H:i");

// Save all alerts in one transaction: either every student gets it, or nobody does
$ok = true;
mysqli_begin_transaction($conn);
try {
    // IDs look like N-1, N-2, ... Take the number after "N-", find the biggest, and go on from there.
    // (CAST makes it compare as numbers, because as text 'N-9' would be bigger than 'N-10'.)
    $sql = "SELECT MAX(CAST(SUBSTRING(notification_id, 3) AS UNSIGNED)) AS last_no FROM notification";
    $row = mysqli_fetch_assoc(mysqli_query($conn, $sql));
    $no  = (int)$row['last_no'];   // an empty table gives NULL, which becomes 0

    foreach ($students as $student) {
        $no++;
        $sid = mysqli_real_escape_string($conn, $student);
        $sql = "INSERT INTO notification (notification_id, employer_id, student_id, job_id, message, date, time)
                VALUES ('N-$no', '$employer', '$sid', '$job', '$message', '$date', '$time')";
        if (!mysqli_query($conn, $sql)) {
            $ok = false;
            break;
        }
    }
}
catch (mysqli_sql_exception $e) {
    // For example, another employer took the same ID at the same moment
    $ok = false;
}

if ($ok) {
    mysqli_commit($conn);
    header("Location: send_alert.php?sent=" . count($students));
}
else {
    mysqli_rollback($conn);   // undo the alerts that were already added
    header("Location: send_alert.php?error=failed");
}
exit();
?>
