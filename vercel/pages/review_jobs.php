<?php
// Feature 4: Admin verification, job listings (Owner: Partha Chakraborty)
// Business rule 3: a job is hidden from students until an admin approves it.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

// Jobs still waiting. LEFT JOIN keeps Secondary jobs, which have no row in primary_job.
$sql1 = "SELECT j.job_id, j.title, j.description, j.payment, j.hours, j.job_type, j.department,
                e.name AS employer, p.tier_no, t.min_cgpa
         FROM job_listing j
         INNER JOIN employer e ON j.employer_id = e.employer_id
         LEFT JOIN primary_job p ON j.job_id = p.job_id
         LEFT JOIN tier t ON p.tier_no = t.tier_no
         WHERE j.status = 'Pending'
         ORDER BY j.title";
$jobs = mysqli_query($conn, $sql1);

// Already checked: who checked the job, and when (JOIN with admin)
$sql2 = "SELECT j.title, j.job_type, j.status, j.review_date, e.name AS employer, a.name AS admin_name
         FROM job_listing j
         INNER JOIN employer e ON j.employer_id = e.employer_id
         INNER JOIN admin a ON j.admin_id = a.admin_id
         WHERE j.status <> 'Pending'
         ORDER BY j.review_date DESC, j.title";
$done_jobs = mysqli_query($conn, $sql2);

$messages = array("Approved" => "Job approved. Students can see it now.", "Rejected" => "Job rejected. Students will not see it.");
$msg = "";
if (isset($_GET['done']) && isset($messages[$_GET['done']])) {
    $msg = $messages[$_GET['done']];
}

$page_title = "Approve Jobs";
$active = "review_jobs.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash dash-wide">
        <h1>Approve <span class="grad-text">jobs</span></h1>
        <p class="dash-sub">Students see a job only after an admin approves it.</p>

        <?php if ($msg != "") { ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php } ?>

        <section class="panel">
            <h2>Jobs waiting <span class="count"><?php echo mysqli_num_rows($jobs); ?></span></h2>
            <?php if (mysqli_num_rows($jobs) > 0) { ?>
                <table class="table">
                    <tr><th>Job</th><th>Employer</th><th>Type</th><th>Dept</th><th>Tier / Min CGPA</th><th>Pay (BDT)</th><th>Hrs/week</th><th>Action</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($jobs)) { ?>
                        <tr>
                            <td class="wrap"><b><?php echo htmlspecialchars($row['title']); ?></b><br><small class="muted"><?php echo htmlspecialchars($row['description'] ?? ""); ?></small></td>
                            <td><?php echo htmlspecialchars($row['employer']); ?></td>
                            <td><?php echo $row['job_type']; ?></td>
                            <td><?php echo ($row['department'] != "") ? htmlspecialchars($row['department']) : "Any"; ?></td>
                            <td><?php echo ($row['job_type'] == "Primary") ? "Tier " . $row['tier_no'] . " / " . $row['min_cgpa'] : "-"; ?></td>
                            <td><?php echo $row['payment']; ?></td>
                            <td><?php echo $row['hours']; ?></td>
                            <td>
                                <form action="update_job.php" method="post" class="actions">
                                    <input type="hidden" name="id" value="<?php echo $row['job_id']; ?>">
                                    <button name="action" value="Approved" class="btn-ok">Approve</button>
                                    <button name="action" value="Rejected" class="btn-no">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No jobs are waiting.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Already checked <span class="count"><?php echo mysqli_num_rows($done_jobs); ?></span></h2>
            <?php if (mysqli_num_rows($done_jobs) > 0) { ?>
                <table class="table">
                    <tr><th>Job</th><th>Employer</th><th>Type</th><th>Status</th><th>Date</th><th>Checked by</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($done_jobs)) { ?>
                        <tr>
                            <td class="wrap"><b><?php echo htmlspecialchars($row['title']); ?></b></td>
                            <td><?php echo htmlspecialchars($row['employer']); ?></td>
                            <td><?php echo $row['job_type']; ?></td>
                            <td><span class="pill pill-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                            <td><?php echo $row['review_date']; ?></td>
                            <td><?php echo htmlspecialchars($row['admin_name']); ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No job has been checked yet.</p>
            <?php } ?>
        </section>
    </main>
</body>
</html>
