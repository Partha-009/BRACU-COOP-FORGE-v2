<?php
// Feature 3: Advanced student search (Owner: Sadman Shahriar Sporsho)
// Employers find verified students by skill, department, CGPA and weekly availability.
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
if (!isset($_SESSION['role']) || $_SESSION['role'] != "employer") {
    header("Location: index.php");
    exit();
}

// Values for the drop-downs
$skills = mysqli_query($conn, "SELECT skill_id, skill_name FROM skill ORDER BY skill_name");
$depts  = mysqli_query($conn, "SELECT DISTINCT department FROM student WHERE verify_status = 'Approved' ORDER BY department");
$days = array("Saturday", "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday");

// What the employer chose (empty = any)
$skill = isset($_GET['skill']) ? mysqli_real_escape_string($conn, $_GET['skill']) : "";
$dept  = isset($_GET['dept'])  ? mysqli_real_escape_string($conn, $_GET['dept'])  : "";
$cgpa  = (isset($_GET['cgpa']) && is_numeric($_GET['cgpa'])) ? $_GET['cgpa'] : "";
$day   = isset($_GET['day'])   ? mysqli_real_escape_string($conn, $_GET['day'])   : "";
$from  = isset($_GET['from'])  ? mysqli_real_escape_string($conn, $_GET['from'])  : "";
$to    = isset($_GET['to'])    ? mysqli_real_escape_string($conn, $_GET['to'])    : "";

$searched = isset($_GET['search']);
$results = array();

if ($searched) {
    // JOIN of 4 tables. Only verified students can be found.
    // LEFT JOIN keeps students who have not listed a skill or a free time yet.
    $sql = "SELECT s.student_id, s.name, s.department, s.cgpa, s.email,
                   k.skill_name, a.day, a.start_time, a.end_time
            FROM student s
            LEFT JOIN student_skill ss ON s.student_id = ss.student_id
            LEFT JOIN skill k ON ss.skill_id = k.skill_id
            LEFT JOIN student_availability a ON s.student_id = a.student_id
            WHERE s.verify_status = 'Approved'";

    // Add a condition only for the filters the employer filled in
    if ($skill != "") { $sql .= " AND ss.skill_id = '$skill'"; }
    if ($dept != "")  { $sql .= " AND s.department = '$dept'"; }
    if ($cgpa != "")  { $sql .= " AND s.cgpa >= $cgpa"; }
    if ($day != "")   { $sql .= " AND a.day = '$day'"; }
    // Free for the whole shift: the slot starts at or before 'from' and ends at or after 'to'
    if ($from != "")  { $sql .= " AND a.start_time <= '$from'"; }
    if ($to != "")    { $sql .= " AND a.end_time >= '$to'"; }

    $sql .= " ORDER BY s.cgpa DESC, s.name, k.skill_name, a.day, a.start_time";
    $res = mysqli_query($conn, $sql);

    // The join gives one row per skill and time slot, so a student can come back many times.
    // Collect those rows into one entry per student.
    $results = array();
    while ($row = mysqli_fetch_assoc($res)) {
        $sid = $row['student_id'];
        if (!isset($results[$sid])) {
            $results[$sid] = $row;
            $results[$sid]['skills'] = array();
            $results[$sid]['slots'] = array();
        }
        if ($row['skill_name'] != "" && !in_array($row['skill_name'], $results[$sid]['skills'])) {
            $results[$sid]['skills'][] = $row['skill_name'];
        }
        if ($row['day'] != "") {
            $slot = $row['day'] . " " . $row['start_time'] . " - " . $row['end_time'];
            if (!in_array($slot, $results[$sid]['slots'])) {
                $results[$sid]['slots'][] = $slot;
            }
        }
    }
}

$page_title = "Find Students";
$active = "search_students.php";
include(__DIR__ . '/header.php');
?>
    <main class="dash dash-wide">
        <h1>Find <span class="grad-text">students</span></h1>
        <p class="dash-sub">Search verified students by skill, department, CGPA and when they are free. Leave a box empty for "any".</p>

        <section class="panel">
            <form action="search_students.php" method="get" class="search-grid">
                <label class="field">
                    <span>Skill</span>
                    <select name="skill">
                        <option value="">Any skill</option>
                        <?php while ($k = mysqli_fetch_assoc($skills)) { ?>
                            <option value="<?php echo $k['skill_id']; ?>" <?php if ($skill == $k['skill_id']) echo "selected"; ?>><?php echo htmlspecialchars($k['skill_name']); ?></option>
                        <?php } ?>
                    </select>
                </label>
                <label class="field">
                    <span>Department</span>
                    <select name="dept">
                        <option value="">Any department</option>
                        <?php while ($d = mysqli_fetch_assoc($depts)) { ?>
                            <option <?php if ($dept == $d['department']) echo "selected"; ?>><?php echo htmlspecialchars($d['department']); ?></option>
                        <?php } ?>
                    </select>
                </label>
                <label class="field">
                    <span>Minimum CGPA</span>
                    <input type="number" name="cgpa" step="0.01" min="0" max="4" value="<?php echo $cgpa; ?>" placeholder="e.g. 3.00">
                </label>
                <label class="field">
                    <span>Free on</span>
                    <select name="day">
                        <option value="">Any day</option>
                        <?php foreach ($days as $d) { ?>
                            <option <?php if ($day == $d) echo "selected"; ?>><?php echo $d; ?></option>
                        <?php } ?>
                    </select>
                </label>
                <label class="field">
                    <span>From</span>
                    <input type="time" name="from" value="<?php echo htmlspecialchars($from); ?>">
                </label>
                <label class="field">
                    <span>To</span>
                    <input type="time" name="to" value="<?php echo htmlspecialchars($to); ?>">
                </label>
                <button type="submit" name="search" value="1" class="btn search-btn">Search</button>
            </form>
        </section>

        <?php if ($searched) { ?>
            <section class="panel">
                <h2>Results <span class="count"><?php echo count($results); ?></span></h2>
                <?php if (count($results) > 0) { ?>
                    <table class="table">
                        <tr><th>Student ID</th><th>Name</th><th>Dept</th><th>CGPA</th><th>Skills</th><th>Free on</th><th>Email</th></tr>
                        <?php foreach ($results as $row) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td><b><?php echo htmlspecialchars($row['name']); ?></b></td>
                                <td><?php echo htmlspecialchars($row['department']); ?></td>
                                <td><?php echo $row['cgpa']; ?></td>
                                <td class="wrap"><?php echo (count($row['skills']) > 0) ? htmlspecialchars(implode(", ", $row['skills'])) : "None listed"; ?></td>
                                <td><?php echo (count($row['slots']) > 0) ? implode("<br>", array_map("htmlspecialchars", $row['slots'])) : "None listed"; ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } else { ?>
                    <p class="empty">No verified student matches these filters.</p>
                <?php } ?>
            </section>
        <?php } ?>
    </main>
</body>
</html>
