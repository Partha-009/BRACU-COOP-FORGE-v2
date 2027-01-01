<?php
// Feature 5: Job application system (Owner: Partha Chakraborty)
// Shows every approved job and whether this student may apply to it.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['user_id'];

// The student: department and CGPA decide which Primary jobs they can take
$sql1 = "SELECT name, department, cgpa FROM student WHERE student_id = '$id'";
$student = mysqli_fetch_assoc(mysqli_query($conn, $sql1));

// The semester that is open for applications right now
$sql2 = "SELECT semester_id, name FROM semester WHERE status = 'Open'";
$res2 = mysqli_query($conn, $sql2);
$semester = mysqli_fetch_assoc($res2);

// Which job type (Primary / Secondary) this student already chose in the open semester.
// Rejected applications do not count: a student rejected from Primary may switch to Secondary.
$chosen_type = "";
if ($semester) {
    $sem = $semester['semester_id'];
    $sql3 = "SELECT j.job_type FROM application a
             INNER JOIN job_listing j ON a.job_id = j.job_id
             WHERE a.student_id = '$id' AND a.semester_id = '$sem' AND a.status <> 'Rejected'";
    $res3 = mysqli_query($conn, $sql3);
    if ($row = mysqli_fetch_assoc($res3)) {
        $chosen_type = $row['job_type'];
    }
}

// Jobs this student already applied to (any semester)
$sql4 = "SELECT job_id, status FROM application WHERE student_id = '$id'";
$res4 = mysqli_query($conn, $sql4);
$applied = array();
while ($row = mysqli_fetch_assoc($res4)) {
    $applied[$row['job_id']] = $row['status'];
}

// Every approved job, with its employer, and its tier + minimum CGPA if it is a Primary job.
// LEFT JOIN keeps Secondary jobs, which have no row in primary_job.
$sql5 = "SELECT j.job_id, j.title, j.description, j.payment, j.hours, j.job_type, j.department,
                e.name AS employer, p.tier_no, t.min_cgpa
         FROM job_listing j
         INNER JOIN employer e ON j.employer_id = e.employer_id
         LEFT JOIN primary_job p ON j.job_id = p.job_id
         LEFT JOIN tier t ON p.tier_no = t.tier_no
         WHERE j.status = 'Approved'
         ORDER BY j.job_type, t.tier_no DESC, j.title";
$jobs = mysqli_query($conn, $sql5);

// Messages sent back from apply_job.php
$messages = array(
    "applied"   => "Application sent! You can follow it in My applications.",
    "closed"    => "No semester is open for applications right now.",
    "notfound"  => "That job is not available.",
    "already"   => "You have already applied to this job.",
    "dept"      => "This Primary job is only for students of its department.",
    "cgpa"      => "Your CGPA is below the minimum for this job's tier.",
    "type"      => "You already chose the other job type this semester. One type per semester.",
    "failed"    => "Something went wrong. Please try again."
);
$msg = "";
$msg_type = "error";
if (isset($_GET['done']) && isset($messages[$_GET['done']])) {
    $msg = $messages[$_GET['done']];
    $msg_type = "success";
}
if (isset($_GET['error']) && isset($messages[$_GET['error']])) {
    $msg = $messages[$_GET['error']];
}

$page_title = "Find Jobs";
$active = "jobs.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash dash-wide">
        <h1>Find <span class="grad-text">jobs</span></h1>
        <p class="dash-sub">
            <?php if ($semester) { ?>
                Applications are open for <b><?php echo htmlspecialchars($semester['name']); ?></b>.
                <?php if ($chosen_type != "") { ?>
                    You chose <b><?php echo $chosen_type; ?></b> jobs this semester.
                <?php } ?>
            <?php } else { ?>
                No semester is open for applications right now.
            <?php } ?>
            Your department: <b><?php echo htmlspecialchars($student['department']); ?></b> · CGPA: <b><?php echo $student['cgpa']; ?></b>
        </p>

        <?php if ($msg != "") { ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <section class="panel">
            <table class="table">
                <tr><th>Job</th><th>Employer</th><th>Type</th><th>Tier / Min CGPA</th><th>Dept</th><th>Pay (BDT)</th><th>Hrs/week</th><th>Apply</th></tr>
                <?php while ($job = mysqli_fetch_assoc($jobs)) {
                    // Can this student apply? The same rules apply_job.php checks again.
                    $reason = "";
                    if (isset($applied[$job['job_id']])) {
                        $reason = $applied[$job['job_id']];
                    }
                    elseif (!$semester) {
                        $reason = "Semester closed";
                    }
                    elseif ($chosen_type != "" && $chosen_type != $job['job_type']) {
                        $reason = "Other type chosen";
                    }
                    elseif ($job['job_type'] == "Primary" && $job['department'] != $student['department']) {
                        $reason = "Other department";
                    }
                    elseif ($job['job_type'] == "Primary" && $student['cgpa'] < $job['min_cgpa']) {
                        $reason = "CGPA too low";
                    }
                ?>
                    <tr>
                        <td><b><?php echo htmlspecialchars($job['title']); ?></b><br><small class="muted"><?php echo htmlspecialchars($job['description']); ?></small></td>
                        <td><?php echo htmlspecialchars($job['employer']); ?></td>
                        <td><?php echo $job['job_type']; ?></td>
                        <td><?php echo ($job['job_type'] == "Primary") ? "Tier " . $job['tier_no'] . " / " . $job['min_cgpa'] : "-"; ?></td>
                        <td><?php echo ($job['department'] != "") ? htmlspecialchars($job['department']) : "Any"; ?></td>
                        <td><?php echo $job['payment']; ?></td>
                        <td><?php echo $job['hours']; ?></td>
                        <td>
                            <?php if ($reason == "") { ?>
                                <form action="apply_job.php" method="post">
                                    <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                    <button class="btn-ok">Apply</button>
                                </form>
                            <?php } elseif (isset($applied[$job['job_id']])) { ?>
                                <span class="pill pill-<?php echo strtolower($reason); ?>"><?php echo $reason; ?></span>
                            <?php } else { ?>
                                <span class="muted"><?php echo $reason; ?></span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>
