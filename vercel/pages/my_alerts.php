<?php
// Feature 8: In-app alerts, student side (Owner: Minhajul Ahmed Pranto)
// Shows the vacancy alerts that employers sent to the logged-in student.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Only a logged-in student can open this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['user_id'];

// Every alert for this student with the job and the employer it is about (JOIN of 3 tables)
$sql = "SELECT n.message, n.date, n.time, j.title, j.job_type, j.payment, j.hours,
               e.name AS employer, e.email
        FROM notification n
        INNER JOIN job_listing j ON n.job_id = j.job_id
        INNER JOIN employer e ON n.employer_id = e.employer_id
        WHERE n.student_id = '$id'
        ORDER BY n.date DESC, n.time DESC";
$alerts = mysqli_query($conn, $sql);

$page_title = "My Alerts";
$active = "my_alerts.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>My <span class="grad-text">alerts</span></h1>
        <p class="dash-sub">Urgent vacancies that employers sent to you, newest first.</p>

        <?php if (mysqli_num_rows($alerts) > 0) { ?>
            <!-- One card per alert -->
            <?php while ($row = mysqli_fetch_assoc($alerts)) { ?>
                <section class="panel">
                    <h2><?php echo htmlspecialchars($row['title']); ?> <span class="count"><?php echo $row['job_type']; ?></span></h2>
                    <!-- htmlspecialchars shows the text as typed, so a message can never run as HTML.
                         nl2br keeps the employer's line breaks. -->
                    <p class="alert-text"><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                    <p class="empty">
                        From <?php echo htmlspecialchars($row['employer']); ?> (<?php echo htmlspecialchars($row['email']); ?>)
                        on <?php echo $row['date']; ?> at <?php echo $row['time']; ?>.
                        Pays <?php echo $row['payment']; ?> BDT for <?php echo $row['hours']; ?> hours a week.
                    </p>
                </section>
            <?php } ?>
        <?php } else { ?>
            <section class="panel">
                <p class="empty">No employer has sent you an alert yet.</p>
            </section>
        <?php } ?>
    </main>
</body>
</html>
