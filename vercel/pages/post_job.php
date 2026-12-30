<?php
// Feature 2: Job posting and tiers (Owner: Sadman Shahriar Sporsho)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['user_id'];

$tiers  = mysqli_query($conn, "SELECT tier_no, min_cgpa, label FROM tier ORDER BY tier_no");
$skills = mysqli_query($conn, "SELECT skill_id, skill_name FROM skill ORDER BY skill_name");

$my_jobs = mysqli_query($conn, "
    SELECT j.job_id, j.title, j.job_type, j.department, j.payment, j.hours, j.status, p.tier_no
    FROM job_listing j
    LEFT JOIN primary_job p ON j.job_id = p.job_id
    WHERE j.employer_id = '$id'
    ORDER BY j.job_id DESC
");

$messages = array(
    "empty"  => "Please fill in all required fields.",
    "num"    => "Payment must be 0 or more and hours must be greater than 0.",
    "type"   => "Please choose a valid job type (Primary or Secondary).",
    "tier"   => "Primary jobs require a valid department and Tier (1-3).",
    "long"   => "One of the fields is too long.",
    "failed" => "Could not post the job. Please try again.",
    "posted" => "Job posted! It will appear to students once an admin approves it."
);
$msg = "";
$msg_type = "error";
if (isset($_GET['error']) && isset($messages[$_GET['error']])) {
    $msg = $messages[$_GET['error']];
}
if (isset($_GET['done']) && isset($messages[$_GET['done']])) {
    $msg = $messages[$_GET['done']];
    $msg_type = "success";
}

$page_title = "Post a Job";
$active = "post_job.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Post a <span class="grad-text">job</span></h1>
        <p class="dash-sub">Create a Primary (department & CGPA tier) or Secondary job listing. An admin reviews it before students can see it.</p>

        <?php if ($msg != "") { ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <section class="panel">
            <h2>New job listing</h2>
            <form action="insert_job.php" method="post" class="form">
                <div class="form-grid">
                    <label class="field">
                        <span>Job title *</span>
                        <input type="text" name="title" maxlength="100" placeholder="e.g. Junior Web Developer Intern" required>
                    </label>
                    <label class="field">
                        <span>Job type *</span>
                        <select name="job_type" id="jobType" required>
                            <option value="Primary">Primary (Department + CGPA Tier)</option>
                            <option value="Secondary">Secondary (Any department, no CGPA limit)</option>
                        </select>
                    </label>
                    <label class="field">
                        <span>Payment (BDT) *</span>
                        <input type="number" name="payment" min="0" placeholder="e.g. 15000" required>
                    </label>
                    <label class="field">
                        <span>Hours per week *</span>
                        <input type="number" name="hours" min="1" placeholder="e.g. 15" required>
                    </label>
                </div>

                <div class="form-grid" id="primaryFields">
                    <label class="field">
                        <span>Department *</span>
                        <select name="department" id="deptField">
                            <option value="">Select department</option>
                            <option>CSE</option><option>CS</option><option>EEE</option><option>ECE</option>
                            <option>BBA</option><option>ARC</option><option>PHR</option><option>ENG</option>
                            <option>ECO</option><option>LLB</option><option>MNS</option>
                        </select>
                    </label>
                    <label class="field">
                        <span>Tier (Minimum CGPA) *</span>
                        <select name="tier_no" id="tierField">
                            <option value="">Select tier</option>
                            <?php while ($t = mysqli_fetch_assoc($tiers)) { ?>
                                <option value="<?php echo $t['tier_no']; ?>">
                                    Tier <?php echo $t['tier_no']; ?> — <?php echo htmlspecialchars($t['label']); ?> (min <?php echo $t['min_cgpa']; ?>)
                                </option>
                            <?php } ?>
                        </select>
                    </label>
                </div>

                <label class="field">
                    <span>Description (up to 255 characters)</span>
                    <textarea name="description" rows="3" maxlength="255" placeholder="Describe the role, tasks, or shift details..."></textarea>
                </label>

                <h3 class="form-title">Required skills <small>(optional)</small></h3>
                <div class="checks">
                    <?php while ($s = mysqli_fetch_assoc($skills)) { ?>
                        <label class="check">
                            <input type="checkbox" name="skills[]" value="<?php echo htmlspecialchars($s['skill_id']); ?>">
                            <span><?php echo htmlspecialchars($s['skill_name']); ?></span>
                        </label>
                    <?php } ?>
                </div>

                <button type="submit" class="btn btn-send">Post job</button>
            </form>
        </section>

        <section class="panel">
            <h2>My posted jobs <span class="count"><?php echo mysqli_num_rows($my_jobs); ?></span></h2>
            <?php if (mysqli_num_rows($my_jobs) > 0) { ?>
                <table class="table">
                    <tr><th>Job ID</th><th>Title</th><th>Type</th><th>Dept / Tier</th><th>Pay (BDT)</th><th>Hrs/wk</th><th>Status</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($my_jobs)) { ?>
                        <tr>
                            <td><?php echo $row['job_id']; ?></td>
                            <td><b><?php echo htmlspecialchars($row['title']); ?></b></td>
                            <td><?php echo $row['job_type']; ?></td>
                            <td><?php echo ($row['job_type'] == "Primary") ? htmlspecialchars($row['department']) . " / Tier " . $row['tier_no'] : "Any"; ?></td>
                            <td><?php echo $row['payment']; ?></td>
                            <td><?php echo $row['hours']; ?></td>
                            <td><span class="pill pill-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">You have not posted any jobs yet.</p>
            <?php } ?>
        </section>
    </main>

    <script>
        var jobType = document.getElementById("jobType");
        var primaryFields = document.getElementById("primaryFields");
        var deptField = document.getElementById("deptField");
        var tierField = document.getElementById("tierField");

        function togglePrimary() {
            var isPrimary = (jobType.value === "Primary");
            primaryFields.style.display = isPrimary ? "grid" : "none";
            deptField.required = isPrimary;
            tierField.required = isPrimary;
        }
        jobType.addEventListener("change", togglePrimary);
        togglePrimary();
    </script>
</body>
</html>
