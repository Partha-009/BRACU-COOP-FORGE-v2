<?php
// Feature 2: Job posting and tiers (Owner: Sadman Shahriar Sporsho)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['title'], $_POST['payment'], $_POST['hours'], $_POST['job_type'])) {
    header("Location: post_job.php?error=empty");
    exit();
}

$employer = $_SESSION['user_id'];
$title    = trim($_POST['title']);
$desc     = isset($_POST['description']) ? str_replace("\r\n", "\n", trim($_POST['description'])) : "";
$payment  = trim($_POST['payment']);
$hours    = trim($_POST['hours']);
$type     = $_POST['job_type'];
$dept     = isset($_POST['department']) ? trim($_POST['department']) : "";
$tier_no  = isset($_POST['tier_no']) ? $_POST['tier_no'] : "";

if ($title == "" || $payment === "" || $hours === "" || $type == "") {
    header("Location: post_job.php?error=empty");
    exit();
}
// Whole numbers only. A week has 168 hours, and payment must fit in an int column.
if (!ctype_digit($payment) || $payment > 1000000 || !ctype_digit($hours) || $hours < 1 || $hours > 168) {
    header("Location: post_job.php?error=num");
    exit();
}
if ($type != "Primary" && $type != "Secondary") {
    header("Location: post_job.php?error=type");
    exit();
}
if (mb_strlen($title, "UTF-8") > 100 || mb_strlen($desc, "UTF-8") > 255 || mb_strlen($dept, "UTF-8") > 10) {
    header("Location: post_job.php?error=long");
    exit();
}
if ($type == "Primary") {
    if ($dept == "" || !in_array($tier_no, array("1", "2", "3"))) {
        header("Location: post_job.php?error=tier");
        exit();
    }
}

$t_sql = mysqli_real_escape_string($conn, $title);
$d_sql = mysqli_real_escape_string($conn, $desc);
$p_val = (int)$payment;
$h_val = (int)$hours;
$dept_val = ($type == "Primary") ? "'" . mysqli_real_escape_string($conn, $dept) . "'" : "NULL";

$ok = true;
mysqli_begin_transaction($conn);
try {
    $res = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(job_id, 3) AS UNSIGNED)) AS last_no FROM job_listing");
    $row = mysqli_fetch_assoc($res);
    $no  = (int)$row['last_no'] + 1;
    $job_id = "J-" . $no;

    $sql1 = "INSERT INTO job_listing (job_id, title, description, payment, hours, job_type, department, employer_id, admin_id, status, review_date)
             VALUES ('$job_id', '$t_sql', '$d_sql', $p_val, $h_val, '$type', $dept_val, '$employer', NULL, 'Pending', NULL)";
    if (!mysqli_query($conn, $sql1)) {
        $ok = false;
    }

    if ($ok) {
        if ($type == "Primary") {
            $t_no = (int)$tier_no;
            $ok = mysqli_query($conn, "INSERT INTO primary_job (job_id, tier_no) VALUES ('$job_id', $t_no)");
        } else {
            $ok = mysqli_query($conn, "INSERT INTO secondary_job (job_id) VALUES ('$job_id')");
        }
    }

    if ($ok && isset($_POST['skills']) && is_array($_POST['skills'])) {
        foreach (array_unique($_POST['skills']) as $skill_id) {
            $sk = mysqli_real_escape_string($conn, $skill_id);
            $chk = mysqli_query($conn, "SELECT skill_id FROM skill WHERE skill_id = '$sk'");
            if (mysqli_num_rows($chk) > 0) {
                mysqli_query($conn, "INSERT INTO job_skill (job_id, skill_id) VALUES ('$job_id', '$sk')");
            }
        }
    }
} catch (mysqli_sql_exception $e) {
    $ok = false;
}

if ($ok) {
    mysqli_commit($conn);
    header("Location: post_job.php?done=posted");
} else {
    mysqli_rollback($conn);
    header("Location: post_job.php?error=failed");
}
exit();
?>
