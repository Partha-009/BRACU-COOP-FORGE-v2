<?php
// Feature 4: Admin verification (Owner: Partha Chakraborty)
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

// Students and employers still waiting for an admin
$sql1 = "SELECT student_id, name, email, department, cgpa FROM student
         WHERE verify_status = 'Pending' ORDER BY name";
$students = mysqli_query($conn, $sql1);

$sql2 = "SELECT employer_id, name, email, contact FROM employer
         WHERE verify_status = 'Pending' ORDER BY name";
$employers = mysqli_query($conn, $sql2);

// Already checked: who checked them, and when (JOIN with admin)
$sql3 = "SELECT s.name, s.verify_status, s.verify_date, a.name AS admin_name
         FROM student s INNER JOIN admin a ON s.admin_id = a.admin_id
         ORDER BY s.verify_date DESC";
$done_students = mysqli_query($conn, $sql3);

$sql4 = "SELECT e.name, e.verify_status, e.verify_date, a.name AS admin_name
         FROM employer e INNER JOIN admin a ON e.admin_id = a.admin_id
         ORDER BY e.verify_date DESC";
$done_employers = mysqli_query($conn, $sql4);

$messages = array("Approved" => "Account approved.", "Rejected" => "Account rejected.");
$msg = "";
if (isset($_GET['done']) && isset($messages[$_GET['done']])) {
    $msg = $messages[$_GET['done']];
}

$page_title = "Verify Users";
$active = "verify_users.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Verify <span class="grad-text">users</span></h1>
        <p class="dash-sub">Unverified students cannot apply and unverified employers cannot post jobs.</p>

        <?php if ($msg != "") { ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php } ?>

        <section class="panel">
            <h2>Students waiting <span class="count"><?php echo mysqli_num_rows($students); ?></span></h2>
            <?php if (mysqli_num_rows($students) > 0) { ?>
                <table class="table">
                    <tr><th>Student ID</th><th>Name</th><th>Email</th><th>Dept</th><th>CGPA</th><th>Action</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo $row['cgpa']; ?></td>
                            <td>
                                <form action="update_verify.php" method="post" class="actions">
                                    <input type="hidden" name="type" value="student">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['student_id']); ?>">
                                    <button name="action" value="Approved" class="btn-ok">Approve</button>
                                    <button name="action" value="Rejected" class="btn-no">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No students are waiting.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Employers waiting <span class="count"><?php echo mysqli_num_rows($employers); ?></span></h2>
            <?php if (mysqli_num_rows($employers) > 0) { ?>
                <table class="table">
                    <tr><th>Employer ID</th><th>Company</th><th>Email</th><th>Contact</th><th>Action</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($employers)) { ?>
                        <tr>
                            <td><?php echo $row['employer_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['contact'] ?? "-"); ?></td>
                            <td>
                                <form action="update_verify.php" method="post" class="actions">
                                    <input type="hidden" name="type" value="employer">
                                    <input type="hidden" name="id" value="<?php echo $row['employer_id']; ?>">
                                    <button name="action" value="Approved" class="btn-ok">Approve</button>
                                    <button name="action" value="Rejected" class="btn-no">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No employers are waiting.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Already checked</h2>
            <table class="table">
                <tr><th>Name</th><th>Type</th><th>Status</th><th>Date</th><th>Checked by</th></tr>
                <?php while ($row = mysqli_fetch_assoc($done_students)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>Student</td>
                        <td><span class="pill pill-<?php echo strtolower($row['verify_status']); ?>"><?php echo $row['verify_status']; ?></span></td>
                        <td><?php echo $row['verify_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['admin_name']); ?></td>
                    </tr>
                <?php } ?>
                <?php while ($row = mysqli_fetch_assoc($done_employers)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>Employer</td>
                        <td><span class="pill pill-<?php echo strtolower($row['verify_status']); ?>"><?php echo $row['verify_status']; ?></span></td>
                        <td><?php echo $row['verify_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['admin_name']); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>
