<?php
// Feature 7: Job application tracker (Owner: Minhajul Ahmed Pranto)
// Shows the logged-in student every job they applied to and its status: Pending, Hired or Rejected.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in student can open this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: index.php");
    exit();
}

// The student ID comes from the session, so a student can only see their own applications
$id = $_SESSION['user_id'];

// 1. How many applications in each status (GROUP BY).
//    Start every status at 0, because GROUP BY returns no row for a status with no applications.
$sql1 = "SELECT status, COUNT(*) AS total FROM application
         WHERE student_id = '$id' GROUP BY status";
$res1 = mysqli_query($conn, $sql1);
$count = array("Pending" => 0, "Hired" => 0, "Rejected" => 0);
while ($row = mysqli_fetch_assoc($res1)) {
    $count[$row['status']] = $row['total'];
}

// 2. Every application with its job, employer and semester (JOIN of 4 tables).
//    application only stores IDs, so the names come from the joined tables. Newest first.
$sql2 = "SELECT j.title, j.job_type, j.payment, j.hours, e.name AS employer,
                s.name AS semester, a.application_date, a.status
         FROM application a
         INNER JOIN job_listing j ON a.job_id = j.job_id
         INNER JOIN employer e ON j.employer_id = e.employer_id
         INNER JOIN semester s ON a.semester_id = s.semester_id
         WHERE a.student_id = '$id'
         ORDER BY a.application_date DESC";
$apps = mysqli_query($conn, $sql2);

$page_title = "My Applications";
$active = "my_applications.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash dash-wide">
        <h1>My <span class="grad-text">applications</span></h1>
        <p class="dash-sub">Every job you applied to, newest first.</p>

        <!-- Totals per status, from query 1 -->
        <div class="stats stats-3">
            <div class="stat stat-pending"><span>Pending</span><b><?php echo $count['Pending']; ?></b></div>
            <div class="stat stat-hired"><span>Hired</span><b><?php echo $count['Hired']; ?></b></div>
            <div class="stat stat-rejected"><span>Rejected</span><b><?php echo $count['Rejected']; ?></b></div>
        </div>

        <!-- One table row per application, from query 2 -->
        <section class="panel">
            <?php if (mysqli_num_rows($apps) > 0) { ?>
                <table class="table">
                    <tr><th>Job</th><th>Employer</th><th>Type</th><th>Pay (BDT)</th><th>Hrs/week</th><th>Semester</th><th>Applied on</th><th>Status</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($apps)) { ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($row['title']); ?></b></td>
                            <td><?php echo htmlspecialchars($row['employer']); ?></td>
                            <td><?php echo $row['job_type']; ?></td>
                            <td><?php echo $row['payment']; ?></td>
                            <td><?php echo $row['hours']; ?></td>
                            <td><?php echo htmlspecialchars($row['semester']); ?></td>
                            <td><?php echo $row['application_date']; ?></td>
                            <!-- The class pill-pending, pill-hired or pill-rejected sets the colour (css/style.css) -->
                            <td><span class="pill pill-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">You have not applied to any job yet.</p>
            <?php } ?>
        </section>
    </main>
</body>
</html>
