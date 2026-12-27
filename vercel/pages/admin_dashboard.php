<?php
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in admin can open this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

$sql1 = "SELECT COUNT(*) AS total FROM student WHERE verify_status = 'Pending'";
$pending_students = mysqli_fetch_assoc(mysqli_query($conn, $sql1));

$sql2 = "SELECT COUNT(*) AS total FROM employer WHERE verify_status = 'Pending'";
$pending_employers = mysqli_fetch_assoc(mysqli_query($conn, $sql2));

$sql3 = "SELECT COUNT(*) AS total FROM job_listing WHERE status = 'Pending'";
$pending_jobs = mysqli_fetch_assoc(mysqli_query($conn, $sql3));

$sql4 = "SELECT COUNT(*) AS total FROM application WHERE status = 'Hired'";
$hired = mysqli_fetch_assoc(mysqli_query($conn, $sql4));

$page_title = "Admin Dashboard";
$active = "admin_dashboard.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Hello, <span class="grad-text"><?php echo $_SESSION['name']; ?></span></h1>
        <p class="dash-sub">Here is what needs your attention.</p>

        <div class="stats">
            <div class="stat"><span>Students to verify</span><b><?php echo $pending_students['total']; ?></b></div>
            <div class="stat"><span>Employers to verify</span><b><?php echo $pending_employers['total']; ?></b></div>
            <div class="stat"><span>Jobs to approve</span><b><?php echo $pending_jobs['total']; ?></b></div>
            <div class="stat"><span>Students hired</span><b><?php echo $hired['total']; ?></b></div>
        </div>

        <a href="verify_users.php" class="action-card">
            <b>Verify users</b>
            <span>Approve or reject new students and employers before they can use the platform.</span>
        </a>

        <!-- Feature 9: platform analytics -->
        <a href="analytics.php" class="action-card">
            <b>Platform analytics</b>
            <span>See students hired, the most active employers and application numbers.</span>
        </a>
    </main>
</body>
</html>
