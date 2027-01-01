<?php
// Feature 7: Application tracker, employer side (Owner: Minhajul Ahmed Pranto)
// The employer sees who applied to their jobs and hires or rejects them.
// The student then sees the new status in my_applications.php.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

// The employer comes from the session, so a company sees only its own applicants
$id = $_SESSION['user_id'];

// JOIN of 4 tables. ORDER BY puts the newest application first.
$sql = "SELECT a.student_id, a.job_id, a.application_date, a.status,
               s.name AS student, s.email, s.department, s.cgpa,
               j.title, j.job_type, m.name AS semester
        FROM application a
        INNER JOIN job_listing j ON a.job_id = j.job_id
        INNER JOIN student s ON a.student_id = s.student_id
        INNER JOIN semester m ON a.semester_id = m.semester_id
        WHERE j.employer_id = '$id'
        ORDER BY a.application_date DESC, s.name";
$res = mysqli_query($conn, $sql);

// Put the ones that still need an answer in their own list
$waiting = array();
$answered = array();
while ($row = mysqli_fetch_assoc($res)) {
    if ($row['status'] == "Pending") {
        $waiting[] = $row;
    }
    else {
        $answered[] = $row;
    }
}

$messages = array("Hired" => "Student hired.", "Rejected" => "Application rejected.");
$msg = "";
if (isset($_GET['done']) && isset($messages[$_GET['done']])) {
    $msg = $messages[$_GET['done']];
}

$page_title = "Applicants";
$active = "applicants.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash dash-wide">
        <h1>Job <span class="grad-text">applicants</span></h1>
        <p class="dash-sub">Hire or reject the students who applied to your jobs. They see your answer in their tracker.</p>

        <?php if ($msg != "") { ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php } ?>

        <section class="panel">
            <h2>Waiting for your answer <span class="count"><?php echo count($waiting); ?></span></h2>
            <?php if (count($waiting) > 0) { ?>
                <table class="table">
                    <tr><th>Student</th><th>Dept</th><th>CGPA</th><th>Job</th><th>Semester</th><th>Applied on</th><th>Action</th></tr>
                    <?php foreach ($waiting as $row) { ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($row['student']); ?></b><br><small class="muted"><?php echo htmlspecialchars($row['email']); ?></small></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo $row['cgpa']; ?></td>
                            <td class="wrap"><?php echo htmlspecialchars($row['title']); ?> (<?php echo $row['job_type']; ?>)</td>
                            <td><?php echo htmlspecialchars($row['semester']); ?></td>
                            <td><?php echo $row['application_date']; ?></td>
                            <td>
                                <form action="update_application.php" method="post" class="actions">
                                    <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($row['student_id']); ?>">
                                    <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                                    <button name="action" value="Hired" class="btn-ok">Hire</button>
                                    <button name="action" value="Rejected" class="btn-no">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No application is waiting.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Answered <span class="count"><?php echo count($answered); ?></span></h2>
            <?php if (count($answered) > 0) { ?>
                <table class="table">
                    <tr><th>Student</th><th>Dept</th><th>CGPA</th><th>Job</th><th>Semester</th><th>Applied on</th><th>Status</th></tr>
                    <?php foreach ($answered as $row) { ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($row['student']); ?></b><br><small class="muted"><?php echo htmlspecialchars($row['email']); ?></small></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo $row['cgpa']; ?></td>
                            <td class="wrap"><?php echo htmlspecialchars($row['title']); ?> (<?php echo $row['job_type']; ?>)</td>
                            <td><?php echo htmlspecialchars($row['semester']); ?></td>
                            <td><?php echo $row['application_date']; ?></td>
                            <td><span class="pill pill-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">You have not answered any application yet.</p>
            <?php } ?>
        </section>
    </main>
</body>
</html>
