<?php
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in student can open this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['user_id'];
$sql = "SELECT * FROM student WHERE student_id = '$id'";
$student = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$sql2 = "SELECT COUNT(*) AS total FROM application WHERE student_id = '$id'";
$apps = mysqli_fetch_assoc(mysqli_query($conn, $sql2));

// Feature 8: how many vacancy alerts this student received
$sql3 = "SELECT COUNT(*) AS total FROM notification WHERE student_id = '$id'";
$alerts = mysqli_fetch_assoc(mysqli_query($conn, $sql3));

$page_title = "Student Dashboard";
$active = "student_dashboard.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Hello, <span class="grad-text"><?php echo htmlspecialchars($student['name']); ?></span></h1>
        <p class="dash-sub">Welcome to your student dashboard.</p>

        <div class="stats">
            <div class="stat"><span>Student ID</span><b><?php echo htmlspecialchars($student['student_id']); ?></b></div>
            <div class="stat"><span>Department</span><b><?php echo htmlspecialchars($student['department']); ?></b></div>
            <div class="stat"><span>CGPA</span><b><?php echo $student['cgpa']; ?></b></div>
            <div class="stat"><span>Applications</span><b><?php echo $apps['total']; ?></b></div>
        </div>

        <!-- Feature 5: job application -->
        <a href="jobs.php" class="action-card">
            <b>Find jobs</b>
            <span>See the approved jobs and apply to the ones that fit your department and CGPA.</span>
        </a>

        <!-- Feature 7: application tracker -->
        <a href="my_applications.php" class="action-card">
            <b>Track my applications</b>
            <span>See every job you applied to and whether you are Pending, Hired or Rejected.</span>
        </a>

        <!-- Feature 8: vacancy alerts -->
        <a href="my_alerts.php" class="action-card">
            <b>My alerts (<?php echo $alerts['total']; ?>)</b>
            <span>Read the urgent vacancy alerts that employers sent to you.</span>
        </a>
    </main>
</body>
</html>
