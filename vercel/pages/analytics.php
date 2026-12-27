<?php
// Feature 9: Platform analytics (Owner: Minhajul Ahmed Pranto)
// Admin page with the platform's numbers: students hired, most active employers, application stats.
// Every number is worked out by the database with GROUP BY and COUNT / SUM.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in admin can open this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

// 1. Applications in each status (GROUP BY). Start at 0, because a status with no rows is not returned.
$sql1 = "SELECT status, COUNT(*) AS total FROM application GROUP BY status";
$res1 = mysqli_query($conn, $sql1);
$count = array("Pending" => 0, "Hired" => 0, "Rejected" => 0);
while ($row = mysqli_fetch_assoc($res1)) {
    $count[$row['status']] = $row['total'];
}
$total = $count['Pending'] + $count['Hired'] + $count['Rejected'];

// Hire rate = hired out of the applications that already have an answer (avoid dividing by 0)
$answered  = $count['Hired'] + $count['Rejected'];
$hire_rate = ($answered > 0) ? round($count['Hired'] * 100 / $answered) . "%" : "-";

// 2. Students hired. DISTINCT counts a student once, even if they were hired for two jobs.
$sql2 = "SELECT COUNT(DISTINCT student_id) AS total FROM application WHERE status = 'Hired'";
$hired_students = mysqli_fetch_assoc(mysqli_query($conn, $sql2));

// 3. Most active employers: jobs posted, then applications received.
//    LEFT JOIN keeps employers with no job or no application (they show 0).
//    One job appears once per application after the join, so jobs are counted with DISTINCT.
$sql3 = "SELECT e.name,
                COUNT(DISTINCT j.job_id) AS jobs,
                COUNT(a.student_id) AS applications,
                SUM(CASE WHEN a.status = 'Hired' THEN 1 ELSE 0 END) AS hired
         FROM employer e
         LEFT JOIN job_listing j ON e.employer_id = j.employer_id
         LEFT JOIN application a ON j.job_id = a.job_id
         WHERE e.verify_status = 'Approved'
         GROUP BY e.employer_id, e.name
         ORDER BY jobs DESC, applications DESC, e.name
         LIMIT 5";
$employers = mysqli_query($conn, $sql3);

// 4. Applications in each semester, newest semester first.
//    SUM(CASE ...) counts only the rows with that status, so one query fills every column.
$sql4 = "SELECT s.name, s.status, COUNT(a.student_id) AS applications,
                SUM(CASE WHEN a.status = 'Pending'  THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN a.status = 'Hired'    THEN 1 ELSE 0 END) AS hired,
                SUM(CASE WHEN a.status = 'Rejected' THEN 1 ELSE 0 END) AS rejected
         FROM semester s
         LEFT JOIN application a ON s.semester_id = a.semester_id
         GROUP BY s.semester_id, s.name, s.status, s.start_date
         ORDER BY s.start_date DESC";
$semesters = mysqli_query($conn, $sql4);

// 5. Primary against secondary jobs
$sql5 = "SELECT j.job_type, COUNT(DISTINCT j.job_id) AS jobs,
                COUNT(a.student_id) AS applications,
                SUM(CASE WHEN a.status = 'Hired' THEN 1 ELSE 0 END) AS hired
         FROM job_listing j
         LEFT JOIN application a ON j.job_id = a.job_id
         GROUP BY j.job_type
         ORDER BY j.job_type";
$types = mysqli_query($conn, $sql5);

// 6. Departments: how many verified students applied, and how many were hired.
//    COUNT ignores NULL, so the CASE without ELSE counts only hired students.
$sql6 = "SELECT s.department, COUNT(DISTINCT s.student_id) AS students,
                COUNT(DISTINCT a.student_id) AS applied,
                COUNT(DISTINCT CASE WHEN a.status = 'Hired' THEN a.student_id END) AS hired
         FROM student s
         LEFT JOIN application a ON s.student_id = a.student_id
         WHERE s.verify_status = 'Approved'
         GROUP BY s.department
         ORDER BY hired DESC, applied DESC, s.department";
$departments = mysqli_query($conn, $sql6);

$page_title = "Platform Analytics";
$active = "analytics.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Platform <span class="grad-text">analytics</span></h1>
        <p class="dash-sub">How students, employers and jobs are doing across all semesters.</p>

        <div class="stats">
            <div class="stat"><span>Students hired</span><b><?php echo $hired_students['total']; ?></b></div>
            <div class="stat"><span>Applications</span><b><?php echo $total; ?></b></div>
            <div class="stat"><span>Waiting for an answer</span><b><?php echo $count['Pending']; ?></b></div>
            <div class="stat"><span>Hired, of those answered</span><b><?php echo $hire_rate; ?></b></div>
        </div>

        <section class="panel">
            <h2>Most active employers</h2>
            <?php if (mysqli_num_rows($employers) > 0) { ?>
                <table class="table">
                    <tr><th>Employer</th><th>Jobs posted</th><th>Applications</th><th>Hired</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($employers)) { ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($row['name']); ?></b></td>
                            <td><?php echo $row['jobs']; ?></td>
                            <td><?php echo $row['applications']; ?></td>
                            <td><?php echo $row['hired']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No verified employers yet.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Applications by semester</h2>
            <?php if (mysqli_num_rows($semesters) > 0) { ?>
                <table class="table">
                    <tr><th>Semester</th><th>Status</th><th>Applications</th><th>Pending</th><th>Hired</th><th>Rejected</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($semesters)) { ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($row['name']); ?></b></td>
                            <td><?php echo $row['status']; ?></td>
                            <td><?php echo $row['applications']; ?></td>
                            <td><?php echo $row['pending']; ?></td>
                            <td><?php echo $row['hired']; ?></td>
                            <td><?php echo $row['rejected']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No semesters yet.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Primary and secondary jobs</h2>
            <?php if (mysqli_num_rows($types) > 0) { ?>
                <table class="table">
                    <tr><th>Job type</th><th>Jobs posted</th><th>Applications</th><th>Hired</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($types)) { ?>
                        <tr>
                            <td><b><?php echo $row['job_type']; ?></b></td>
                            <td><?php echo $row['jobs']; ?></td>
                            <td><?php echo $row['applications']; ?></td>
                            <td><?php echo $row['hired']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No jobs yet.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Students by department</h2>
            <?php if (mysqli_num_rows($departments) > 0) { ?>
                <table class="table">
                    <tr><th>Department</th><th>Verified students</th><th>Applied</th><th>Hired</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($departments)) { ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($row['department']); ?></b></td>
                            <td><?php echo $row['students']; ?></td>
                            <td><?php echo $row['applied']; ?></td>
                            <td><?php echo $row['hired']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No verified students yet.</p>
            <?php } ?>
        </section>
    </main>
</body>
</html>
