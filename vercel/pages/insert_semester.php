<?php
// Feature 6: Semester management, saves the form of semesters.php (Owner: Partha Chakraborty)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['id']) || !isset($_POST['name']) || !isset($_POST['start']) || !isset($_POST['end'])) {
    header("Location: semesters.php?error=empty");
    exit();
}

$id    = strtoupper(trim($_POST['id']));
$name  = trim($_POST['name']);
$start = $_POST['start'];
$end   = $_POST['end'];

if ($id == "" || $name == "" || $start == "" || $end == "") {
    header("Location: semesters.php?error=empty");
    exit();
}
if (mb_strlen($id, "UTF-8") > 10 || mb_strlen($name, "UTF-8") > 20) {
    header("Location: semesters.php?error=long");
    exit();
}
// Both must be real dates (YYYY-MM-DD), and the end must be later than the start
if (date("Y-m-d", (int)strtotime($start)) != $start || date("Y-m-d", (int)strtotime($end)) != $end || $end <= $start) {
    header("Location: semesters.php?error=date");
    exit();
}

// Clean the input so it cannot break the SQL queries
$id   = mysqli_real_escape_string($conn, $id);
$name = mysqli_real_escape_string($conn, $name);

$check = "SELECT semester_id FROM semester WHERE semester_id = '$id'";
if (mysqli_num_rows(mysqli_query($conn, $check)) != 0) {
    header("Location: semesters.php?error=exists");
    exit();
}

// A new semester starts as Closed. The admin opens it with the Open button.
$sql = "INSERT INTO semester VALUES ('$id', '$name', '$start', '$end', 'Closed')";
mysqli_query($conn, $sql);

if (mysqli_affected_rows($conn) == 1) {
    header("Location: semesters.php?done=added");
}
else {
    header("Location: semesters.php?error=failed");
}
exit();
?>
