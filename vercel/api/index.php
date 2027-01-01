<?php
// The only Serverless Function of this site (Vercel's Hobby plan allows at most 12).
// vercel.json sends every request here; this file then runs the matching page from ../pages/.

$pages = array(
    "index.php", "login.php", "logout.php",
    "register.php", "insert_student.php",
    "student_dashboard.php", "employer_dashboard.php", "admin_dashboard.php",
    "verify_users.php", "jobs.php", "apply_job.php", "search_students.php", "update_verify.php", "my_applications.php",
    "send_alert.php", "insert_alert.php", "my_alerts.php", "analytics.php",
    "post_job.php", "insert_job.php", "review_jobs.php", "update_job.php",
    "applicants.php", "update_application.php", "semesters.php", "insert_semester.php", "update_semester.php",
    "register_employer.php", "insert_employer.php"
);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$page = basename($path);
if ($path == "/" || $page == "" || $page == "api") {
    $page = "index.php";
}

if (in_array($page, $pages)) {
    require __DIR__ . "/../pages/" . $page;
}
else {
    http_response_code(404);
    echo "Page not found.";
}
?>
