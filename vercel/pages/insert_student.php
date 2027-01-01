<?php
// Feature 1: Student registration (Owner: Sadman Shahriar Sporsho)
require_once(__DIR__ . '/DBconnect.php');

if (isset($_POST['sid']) && isset($_POST['sname']) && isset($_POST['email'])
    && isset($_POST['password']) && isset($_POST['dept']) && isset($_POST['cgpa'])) {

    $sid   = mysqli_real_escape_string($conn, trim($_POST['sid']));
    $name  = mysqli_real_escape_string($conn, trim($_POST['sname']));
    // Emails are always saved in small letters (Test@G.bracu.ac.bd -> test@g.bracu.ac.bd)
    $email = mysqli_real_escape_string($conn, strtolower(trim($_POST['email'])));
    $pass  = mysqli_real_escape_string($conn, $_POST['password']);
    $dept  = mysqli_real_escape_string($conn, $_POST['dept']);
    $cgpa  = $_POST['cgpa'];

    if ($sid == "" || $name == "" || $email == "" || $pass == "" || $dept == "" || $cgpa == "") {
        header("Location: register.php?error=empty");
        exit();
    }
    if (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 4) {
        header("Location: register.php?error=cgpa");
        exit();
    }

    // Not longer than the table columns allow (the form has maxlength, but a form can be edited)
    // mb_strlen counts letters, so a Bangla name is measured correctly.
    if (mb_strlen(trim($_POST['sid']), "UTF-8") > 10 || mb_strlen(trim($_POST['sname']), "UTF-8") > 50
        || mb_strlen(trim($_POST['email']), "UTF-8") > 100 || mb_strlen($_POST['password'], "UTF-8") > 50
        || mb_strlen($_POST['dept'], "UTF-8") > 10) {
        header("Location: register.php?error=long");
        exit();
    }

    // Is this student ID or email already used?
    $check = "SELECT student_id FROM student WHERE student_id = '$sid' OR email = '$email'";
    if (mysqli_num_rows(mysqli_query($conn, $check)) != 0) {
        header("Location: register.php?error=exists");
        exit();
    }

    // The same email must not belong to an employer or an admin either
    $check2 = "SELECT employer_id FROM employer WHERE email = '$email'";
    $check3 = "SELECT admin_id FROM admin WHERE email = '$email'";
    if (mysqli_num_rows(mysqli_query($conn, $check2)) != 0 || mysqli_num_rows(mysqli_query($conn, $check3)) != 0) {
        header("Location: register.php?error=exists");
        exit();
    }

    // 1. The student row (not verified yet, so admin_id and verify_date are NULL)
    $sql = "INSERT INTO student VALUES ('$sid', '$name', '$email', '$pass', '$dept', $cgpa, NULL, 'Pending', NULL)";
    mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) == 1) {

        // 2. Skills: one row per ticked skill in student_skill
        if (isset($_POST['skills']) && is_array($_POST['skills'])) {
            foreach (array_unique($_POST['skills']) as $skill_id) {
                $skill_id = mysqli_real_escape_string($conn, $skill_id);
                // Save it only if this skill really exists in the skill table
                if (mysqli_num_rows(mysqli_query($conn, "SELECT skill_id FROM skill WHERE skill_id = '$skill_id'")) != 0) {
                    mysqli_query($conn, "INSERT INTO student_skill VALUES ('$sid', '$skill_id')");
                }
            }
        }

        // 3. Availability: one row per filled time slot in student_availability
        //    (the same day + start time twice would break the primary key, so skip repeats)
        $added = array();
        $slots = (isset($_POST['day']) && is_array($_POST['day'])) ? count($_POST['day']) : 0;
        for ($i = 0; $i < $slots; $i++) {
            $day   = mysqli_real_escape_string($conn, $_POST['day'][$i]);
            $start = mysqli_real_escape_string($conn, $_POST['start'][$i]);
            $end   = mysqli_real_escape_string($conn, $_POST['end'][$i]);
            if ($day != "" && strlen($day) <= 10 && strlen($start) == 5 && strlen($end) == 5 && $end > $start && !in_array($day . $start, $added)) {
                mysqli_query($conn, "INSERT INTO student_availability VALUES ('$sid', '$day', '$start', '$end')");
                $added[] = $day . $start;
            }
        }

        header("Location: index.php?msg=registered");
        exit();
    }
    else {
        header("Location: register.php?error=failed");
        exit();
    }
}
else {
    header("Location: register.php?error=empty");
    exit();
}
?>
