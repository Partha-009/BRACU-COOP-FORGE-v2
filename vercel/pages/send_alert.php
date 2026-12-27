<?php
// Feature 8: In-app alerts, employer side (Owner: Minhajul Ahmed Pranto)
// The employer picks one of their approved jobs, ticks the students to alert and writes a message.
// The form is saved by insert_alert.php. Students read the alerts in my_alerts.php.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in employer can open this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['user_id'];

// 1. Jobs for the drop-down: only this employer's own jobs, and only the ones an admin
//    approved (business rule 3: students must not hear about an unapproved job)
$sql1 = "SELECT job_id, title, job_type FROM job_listing
         WHERE employer_id = '$id' AND status = 'Approved' ORDER BY title";
$jobs = mysqli_query($conn, $sql1);

// 2. Students who can be alerted: only verified ones.
//    LEFT JOIN keeps students who have no skills yet.
//    GROUP_CONCAT puts all skills of one student in a single cell, e.g. "Python, Tutoring".
$sql2 = "SELECT s.student_id, s.name, s.department,
                GROUP_CONCAT(k.skill_name ORDER BY k.skill_name SEPARATOR ', ') AS skills
         FROM student s
         LEFT JOIN student_skill ss ON s.student_id = ss.student_id
         LEFT JOIN skill k ON ss.skill_id = k.skill_id
         WHERE s.verify_status = 'Approved'
         GROUP BY s.student_id, s.name, s.department
         ORDER BY s.name";
$students = mysqli_query($conn, $sql2);

// 3. Alerts this employer already sent, newest first (JOIN of 3 tables)
$sql3 = "SELECT n.date, n.time, n.message, s.name AS student, j.title
         FROM notification n
         INNER JOIN student s ON n.student_id = s.student_id
         INNER JOIN job_listing j ON n.job_id = j.job_id
         WHERE n.employer_id = '$id'
         ORDER BY n.date DESC, n.time DESC, s.name";
$sent = mysqli_query($conn, $sql3);

// Messages sent back from insert_alert.php
$errors = array(
    "empty"   => "Please choose a job, write a message and tick at least one student.",
    "long"    => "The message can be at most 255 characters.",
    "job"     => "You can only send alerts about your own approved jobs.",
    "student" => "One of the chosen students is not verified. No alert was sent.",
    "failed"  => "The alerts could not be sent. Please try again."
);
$msg = "";
$msg_type = "error";
if (isset($_GET['error']) && isset($errors[$_GET['error']])) {
    $msg = $errors[$_GET['error']];
}
if (isset($_GET['sent'])) {
    $msg = "Alert sent to " . (int)$_GET['sent'] . " student(s).";
    $msg_type = "success";
}

$page_title = "Send Alerts";
$active = "send_alert.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Send <span class="grad-text">alerts</span></h1>
        <p class="dash-sub">Tell specific students about an urgent vacancy.</p>

        <?php if ($msg != "") { ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <!-- New alert form -->
        <section class="panel">
            <h2>New alert</h2>
            <?php if (mysqli_num_rows($jobs) > 0) { ?>
                <form action="insert_alert.php" method="post" id="alertForm">
                    <label class="field">
                        <span>Job *</span>
                        <select name="job_id" required>
                            <option value="">Select a job</option>
                            <?php while ($row = mysqli_fetch_assoc($jobs)) { ?>
                                <option value="<?php echo $row['job_id']; ?>"><?php echo htmlspecialchars($row['title']); ?> (<?php echo $row['job_type']; ?>)</option>
                            <?php } ?>
                        </select>
                    </label>

                    <label class="field">
                        <span>Message * (up to 255 characters)</span>
                        <textarea name="message" rows="3" maxlength="255" placeholder="Urgent opening, apply this week!" required></textarea>
                    </label>

                    <h3 class="form-title">Students *</h3>
                    <table class="table">
                        <tr><th>Alert</th><th>Name</th><th>Student ID</th><th>Dept</th><th>Skills</th></tr>
                        <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                            <tr>
                                <!-- students[] sends every ticked student ID to PHP as one array -->
                                <td><input type="checkbox" class="tick" name="students[]" value="<?php echo htmlspecialchars($row['student_id']); ?>" aria-label="Alert <?php echo htmlspecialchars($row['name']); ?>"></td>
                                <td><b><?php echo htmlspecialchars($row['name']); ?></b></td>
                                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['department']); ?></td>
                                <td class="wrap"><?php echo htmlspecialchars($row['skills'] ?? "None listed"); ?></td>
                            </tr>
                        <?php } ?>
                    </table>

                    <button type="submit" class="btn btn-send">Send alert</button>
                </form>
            <?php } else { ?>
                <p class="empty">You have no approved job yet. You can send alerts once an admin approves one of your jobs.</p>
            <?php } ?>
        </section>

        <!-- Alerts already sent -->
        <section class="panel">
            <h2>Sent alerts <span class="count"><?php echo mysqli_num_rows($sent); ?></span></h2>
            <?php if (mysqli_num_rows($sent) > 0) { ?>
                <table class="table">
                    <tr><th>Date</th><th>Time</th><th>Student</th><th>Job</th><th>Message</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($sent)) { ?>
                        <tr>
                            <td><?php echo $row['date']; ?></td>
                            <td><?php echo $row['time']; ?></td>
                            <td><?php echo htmlspecialchars($row['student']); ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td class="wrap"><?php echo htmlspecialchars($row['message']); ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">You have not sent any alert yet.</p>
            <?php } ?>
        </section>
    </main>

    <script>
        // HTML cannot require "at least one checkbox", so check it here.
        // This keeps the typed message on screen. insert_alert.php checks it again on the server.
        var form = document.getElementById("alertForm");
        if (form) {
            form.addEventListener("submit", function (e) {
                if (form.querySelectorAll(".tick:checked").length == 0) {
                    e.preventDefault();
                    alert("Please tick at least one student.");
                }
            });
        }
    </script>
</body>
</html>
