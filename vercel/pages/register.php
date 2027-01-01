<?php
// Feature 1: Student registration (Owner: Sadman Shahriar Sporsho)
require_once(__DIR__ . '/DBconnect.php');

// Skills list comes from the skill table
$skills = mysqli_query($conn, "SELECT * FROM skill ORDER BY skill_name");

$messages = array(
    "empty"  => "Please fill in all the required fields.",
    "exists" => "This student ID or email is already registered.",
    "long"   => "One of the fields is too long.",
    "cgpa"   => "CGPA must be between 0.00 and 4.00.",
    "failed" => "Registration failed. Please try again."
);
$msg = "";
if (isset($_GET['error']) && isset($messages[$_GET['error']])) {
    $msg = $messages[$_GET['error']];
}
$days = array("Saturday", "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | BRACU Co-op Forge</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <main class="register-wrap">
        <div class="brand register-brand">
            <span class="brand-mark">CF</span>
            <span class="brand-name">BRACU <b>Co-op Forge</b></span>
        </div>

        <section class="card card-wide" data-role="student">
            <h2>Create your student account</h2>
            <p class="card-sub">An admin will verify your account before you can apply for jobs.</p>

            <?php if ($msg != "") { ?>
                <div class="alert alert-error"><?php echo $msg; ?></div>
            <?php } ?>

            <form action="insert_student.php" method="post" class="form">

                <h3 class="form-title">Basic information</h3>
                <div class="form-grid">
                    <label class="field">
                        <span>Student ID *</span>
                        <input type="text" name="sid" maxlength="10" placeholder="24201426" required>
                    </label>
                    <label class="field">
                        <span>Full name *</span>
                        <input type="text" name="sname" maxlength="50" placeholder="Your name" required>
                    </label>
                    <label class="field">
                        <span>BRACU email *</span>
                        <input type="email" name="email" maxlength="100" placeholder="you@g.bracu.ac.bd" required>
                    </label>
                    <label class="field">
                        <span>Password *</span>
                        <input type="password" name="password" maxlength="50" placeholder="Choose a password" required>
                    </label>
                    <label class="field">
                        <span>Department *</span>
                        <select name="dept" required>
                            <option value="">Select department</option>
                            <option>CSE</option><option>CS</option><option>EEE</option><option>ECE</option>
                            <option>BBA</option><option>ARC</option><option>PHR</option><option>ENG</option>
                            <option>ECO</option><option>LLB</option><option>MNS</option>
                        </select>
                    </label>
                    <label class="field">
                        <span>CGPA *</span>
                        <input type="number" name="cgpa" step="0.01" min="0" max="4" placeholder="3.50" required>
                    </label>
                </div>

                <h3 class="form-title">Skills</h3>
                <div class="checks">
                    <?php while ($s = mysqli_fetch_assoc($skills)) { ?>
                        <label class="check">
                            <input type="checkbox" name="skills[]" value="<?php echo $s['skill_id']; ?>">
                            <span><?php echo htmlspecialchars($s['skill_name']); ?></span>
                        </label>
                    <?php } ?>
                </div>

                <h3 class="form-title">Weekly availability <small>(up to 3 time slots)</small></h3>
                <?php for ($i = 0; $i < 3; $i++) { ?>
                    <div class="slot">
                        <select name="day[]">
                            <option value="">Day</option>
                            <?php foreach ($days as $d) { echo "<option>$d</option>"; } ?>
                        </select>
                        <input type="time" name="start[]">
                        <span class="slot-to">to</span>
                        <input type="time" name="end[]">
                    </div>
                <?php } ?>

                <button type="submit" class="btn">Register</button>
            </form>

            <p class="card-foot">Already have an account? <a href="index.php">Sign in</a></p>
        </section>
    </main>
</body>
</html>
