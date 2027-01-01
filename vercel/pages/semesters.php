<?php
// Feature 6: Semester management (Owner: Partha Chakraborty)
// The admin adds semesters and opens or closes them. Students can apply only while one is open,
// and the "one job type per semester" rule is counted inside that semester.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

// Every semester with its number of applications.
// LEFT JOIN keeps a new semester that has no application yet (it shows 0).
$sql = "SELECT s.semester_id, s.name, s.start_date, s.end_date, s.status, COUNT(a.student_id) AS applications
        FROM semester s
        LEFT JOIN application a ON s.semester_id = a.semester_id
        GROUP BY s.semester_id, s.name, s.start_date, s.end_date, s.status
        ORDER BY s.start_date DESC";
$semesters = mysqli_query($conn, $sql);

// Messages sent back from insert_semester.php and update_semester.php
$messages = array(
    "added"  => "Semester added. Open it when applications should start.",
    "opened" => "Semester opened. Students can apply now.",
    "closed" => "Semester closed. Students cannot apply until a semester is open.",
    "empty"  => "Please fill in every field.",
    "long"   => "The ID can have 10 characters and the name 20.",
    "date"   => "The end date must be after the start date.",
    "exists" => "A semester with this ID already exists.",
    "open"   => "Another semester is still open. Close it first.",
    "failed" => "Something went wrong. Please try again."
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

$page_title = "Semesters";
$active = "semesters.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash">
        <h1>Manage <span class="grad-text">semesters</span></h1>
        <p class="dash-sub">Only one semester can be open at a time. Students apply in the open semester.</p>

        <?php if ($msg != "") { ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <section class="panel">
            <h2>All semesters <span class="count"><?php echo mysqli_num_rows($semesters); ?></span></h2>
            <?php if (mysqli_num_rows($semesters) > 0) { ?>
                <table class="table">
                    <tr><th>ID</th><th>Name</th><th>Starts</th><th>Ends</th><th>Applications</th><th>Status</th><th>Action</th></tr>
                    <?php while ($row = mysqli_fetch_assoc($semesters)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['semester_id']); ?></td>
                            <td><b><?php echo htmlspecialchars($row['name']); ?></b></td>
                            <td><?php echo $row['start_date']; ?></td>
                            <td><?php echo $row['end_date']; ?></td>
                            <td><?php echo $row['applications']; ?></td>
                            <td><span class="pill pill-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                            <td>
                                <form action="update_semester.php" method="post" class="actions">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['semester_id']); ?>">
                                    <?php if ($row['status'] == "Open") { ?>
                                        <button name="status" value="Closed" class="btn-no">Close</button>
                                    <?php } else { ?>
                                        <button name="status" value="Open" class="btn-ok">Open</button>
                                    <?php } ?>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="empty">No semesters yet. Add the first one below.</p>
            <?php } ?>
        </section>

        <section class="panel">
            <h2>Add a semester</h2>
            <form action="insert_semester.php" method="post" class="form">
                <div class="form-grid">
                    <label class="field">
                        <span>Semester ID *</span>
                        <input type="text" name="id" maxlength="10" placeholder="SPR27" required>
                    </label>
                    <label class="field">
                        <span>Name *</span>
                        <input type="text" name="name" maxlength="20" placeholder="Spring 2027" required>
                    </label>
                    <label class="field">
                        <span>Start date *</span>
                        <input type="date" name="start" required>
                    </label>
                    <label class="field">
                        <span>End date *</span>
                        <input type="date" name="end" required>
                    </label>
                </div>
                <button type="submit" class="btn">Add semester</button>
            </form>
        </section>
    </main>
</body>
</html>
