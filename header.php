<?php
// Top bar shared by every page after login.
// Each page sets $page_title and $active before including this file.

// Do not let the browser keep an old copy of a logged-in page (Back button after logout)
header("Cache-Control: no-store, no-cache, must-revalidate");

$links = array(
    "student"  => array("student_dashboard.php" => "Dashboard", "jobs.php" => "Find jobs", "my_applications.php" => "My applications", "my_alerts.php" => "My alerts"),
    "employer" => array("employer_dashboard.php" => "Dashboard", "post_job.php" => "Post job", "applicants.php" => "Applicants", "search_students.php" => "Find students", "send_alert.php" => "Send alerts"),
    "admin"    => array("admin_dashboard.php" => "Dashboard", "verify_users.php" => "Verify users", "review_jobs.php" => "Approve jobs", "semesters.php" => "Semesters", "analytics.php" => "Analytics")
);
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | BRACU Co-op Forge</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dash-page theme-<?php echo $role; ?>">
    <header class="topbar">
        <div class="brand">
            <span class="brand-mark">CF</span>
            <span class="brand-name">BRACU <b>Co-op Forge</b></span>
        </div>
        <nav class="nav">
            <?php foreach ($links[$role] as $file => $label) { ?>
                <a href="<?php echo $file; ?>" class="<?php if ($file == $active) echo 'active'; ?>"><?php echo $label; ?></a>
            <?php } ?>
        </nav>
        <div class="topbar-right">
            <span class="badge"><?php echo ucfirst($role); ?></span>
            <a href="logout.php" class="btn btn-small">Log out</a>
        </div>
    </header>
