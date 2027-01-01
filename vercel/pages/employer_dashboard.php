<?php
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in employer can open this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['user_id'];
$sql = "SELECT * FROM employer WHERE employer_id = '$id'";
$employer = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$sql2 = "SELECT COUNT(*) AS total FROM job_listing WHERE employer_id = '$id'";
$jobs = mysqli_fetch_assoc(mysqli_query($conn, $sql2));

$sql3 = "SELECT COUNT(*) AS total FROM application a
         INNER JOIN job_listing j ON a.job_id = j.job_id
         WHERE j.employer_id = '$id'";
$applicants = mysqli_fetch_assoc(mysqli_query($conn, $sql3));

$sql4 = "SELECT COUNT(*) AS total FROM application a
         INNER JOIN job_listing j ON a.job_id = j.job_id
         WHERE j.employer_id = '$id' AND a.status = 'Pending'";
$waiting = mysqli_fetch_assoc(mysqli_query($conn, $sql4));

$page_title = "Employer Dashboard";
$active = "employer_dashboard.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Hello, <span class="grad-text"><?php echo htmlspecialchars($employer['name']); ?></span></h1>
        <p class="dash-sub">Welcome to your employer dashboard.</p>

        <div class="stats">
            <div class="stat"><span>Employer ID</span><b><?php echo $employer['employer_id']; ?></b></div>
            <div class="stat"><span>Contact</span><b><?php echo htmlspecialchars($employer['contact'] ?? "-"); ?></b></div>
            <div class="stat"><span>Jobs posted</span><b><?php echo $jobs['total']; ?></b></div>
            <div class="stat"><span>Applicants</span><b><?php echo $applicants['total']; ?></b></div>
        </div>

        <!-- Feature 2: job posting -->
        <a href="post_job.php" class="action-card">
            <b>Post a job</b>
            <span>Create a Primary (tiered) or Secondary job listing for admin approval.</span>
        </a>

        <!-- Feature 7: the answer the student sees in the tracker -->
        <a href="applicants.php" class="action-card">
            <b>Applicants (<?php echo $waiting['total']; ?> waiting)</b>
            <span>See who applied to your jobs, then hire or reject them.</span>
        </a>

        <!-- Feature 3: student search -->
        <a href="search_students.php" class="action-card">
            <b>Find students</b>
            <span>Search verified students by skill, department, CGPA and free time.</span>
        </a>

        <!-- Feature 8: vacancy alerts -->
        <a href="send_alert.php" class="action-card">
            <b>Send an urgent alert</b>
            <span>Tell specific students about one of your approved jobs.</span>
        </a>
    </main>
</body>
</html>
