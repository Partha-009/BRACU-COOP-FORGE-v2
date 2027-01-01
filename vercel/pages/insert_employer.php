<?php
// Employer registration, saves the form of register_employer.php
require_once(__DIR__ . '/DBconnect.php');

if (!isset($_POST['ename']) || !isset($_POST['contact']) || !isset($_POST['email']) || !isset($_POST['password'])) {
    header("Location: register_employer.php?error=empty");
    exit();
}

$name    = trim($_POST['ename']);
$contact = trim($_POST['contact']);
$email   = strtolower(trim($_POST['email']));   // emails are always saved in small letters
$pass    = $_POST['password'];

if ($name == "" || $contact == "" || $email == "" || $pass == "") {
    header("Location: register_employer.php?error=empty");
    exit();
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register_employer.php?error=email");
    exit();
}
if (mb_strlen($name, "UTF-8") > 100 || mb_strlen($contact, "UTF-8") > 20
    || mb_strlen($email, "UTF-8") > 100 || mb_strlen($pass, "UTF-8") > 50) {
    header("Location: register_employer.php?error=long");
    exit();
}

// Clean the input so it cannot break the SQL queries
$name    = mysqli_real_escape_string($conn, $name);
$contact = mysqli_real_escape_string($conn, $contact);
$email   = mysqli_real_escape_string($conn, $email);
$pass    = mysqli_real_escape_string($conn, $pass);

// One email belongs to one account only
$check1 = "SELECT employer_id FROM employer WHERE email = '$email'";
$check2 = "SELECT student_id FROM student WHERE email = '$email'";
$check3 = "SELECT admin_id FROM admin WHERE email = '$email'";
if (mysqli_num_rows(mysqli_query($conn, $check1)) != 0
    || mysqli_num_rows(mysqli_query($conn, $check2)) != 0
    || mysqli_num_rows(mysqli_query($conn, $check3)) != 0) {
    header("Location: register_employer.php?error=exists");
    exit();
}

// IDs look like E-101, E-102, ... Find the biggest number and add 1.
$last = 100;
$res = mysqli_query($conn, "SELECT employer_id FROM employer");
while ($row = mysqli_fetch_assoc($res)) {
    $no = (int)substr($row['employer_id'], 2);
    if ($no > $last) {
        $last = $no;
    }
}
$id = "E-" . ($last + 1);

// Not verified yet, so admin_id and verify_date are NULL
$sql = "INSERT INTO employer VALUES ('$id', '$name', '$email', '$pass', '$contact', NULL, 'Pending', NULL)";
mysqli_query($conn, $sql);

if (mysqli_affected_rows($conn) == 1) {
    header("Location: index.php?msg=registered");
}
else {
    header("Location: register_employer.php?error=failed");
}
exit();
?>
