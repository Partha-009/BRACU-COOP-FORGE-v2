<?php
// Employer registration. An admin verifies the company in verify_users.php (Feature 4).
$messages = array(
    "empty"  => "Please fill in all the fields.",
    "exists" => "This email is already registered.",
    "long"   => "One of the fields is too long.",
    "email"  => "Please enter a valid email address.",
    "failed" => "Registration failed. Please try again."
);
$msg = "";
if (isset($_GET['error']) && isset($messages[$_GET['error']])) {
    $msg = $messages[$_GET['error']];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Registration | BRACU Co-op Forge</title>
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

        <section class="card card-wide" data-role="employer">
            <h2>Register your company</h2>
            <p class="card-sub">An admin will verify your company before you can post jobs.</p>

            <?php if ($msg != "") { ?>
                <div class="alert alert-error"><?php echo $msg; ?></div>
            <?php } ?>

            <form action="insert_employer.php" method="post" class="form">
                <div class="form-grid">
                    <label class="field">
                        <span>Company name *</span>
                        <input type="text" name="ename" maxlength="100" placeholder="TechNova Ltd." required>
                    </label>
                    <label class="field">
                        <span>Contact number *</span>
                        <input type="text" name="contact" maxlength="20" placeholder="01711000001" required>
                    </label>
                    <label class="field">
                        <span>Email *</span>
                        <input type="email" name="email" maxlength="100" placeholder="hr@company.com" required>
                    </label>
                    <label class="field">
                        <span>Password *</span>
                        <input type="password" name="password" maxlength="50" placeholder="Choose a password" required>
                    </label>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>

            <p class="card-foot">Already have an account? <a href="index.php">Sign in</a></p>
        </section>
    </main>
</body>
</html>
