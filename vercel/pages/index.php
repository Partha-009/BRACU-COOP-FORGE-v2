<?php
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
// Do not let the browser keep an old copy of this page (Back button)
header("Cache-Control: no-store, no-cache, must-revalidate");

// Already logged in? Go straight to the right dashboard.
if (isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . "_dashboard.php");
    exit();
}

// Messages sent back from login.php / logout.php
$messages = array(
    "wrong"   => "Email or password is wrong for this role.",
    "empty"   => "Please fill in your email and password.",
    "pending" => "Your account is waiting for admin verification.",
    "rejected" => "Your account was not approved by the admin.",
    "logout"  => "You have logged out. See you soon!",
    "registered" => "Registration done! You can sign in after an admin verifies your account."
);
$msg = "";
$msg_type = "error";
if (isset($_GET['error']) && isset($messages[$_GET['error']])) {
    $msg = $messages[$_GET['error']];
}
if (isset($_GET['msg']) && isset($messages[$_GET['msg']])) {
    $msg = $messages[$_GET['msg']];
    $msg_type = "success";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BRACU Co-op Forge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <main class="login-wrap">

        <!-- Left: brand and vision -->
        <section class="hero">
            <div class="brand">
                <span class="brand-mark">CF</span>
                <span class="brand-name">BRACU <b>Co-op Forge</b></span>
            </div>
            <h1>Work that fits <span class="grad-text">your semester.</span></h1>
            <p class="hero-text">
                A trusted hiring platform for BRAC University. Verified employers,
                CGPA-tiered jobs in your field, and part-time work for every talent.
            </p>
            <ul class="hero-points">
                <li><span class="dot dot-pink"></span>Every student and employer verified by the university</li>
                <li><span class="dot dot-orange"></span>Primary jobs matched to your department and tier</li>
                <li><span class="dot dot-teal"></span>Secondary jobs for tutoring, campus work and skills</li>
            </ul>
        </section>

        <!-- Right: login card -->
        <section class="card" id="loginCard" data-role="student">
            <h2>Welcome back</h2>
            <p class="card-sub">Choose who you are and sign in.</p>

            <?php if ($msg != "") { ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php } ?>

            <form action="login.php" method="post" class="form">

                <div class="roles">
                    <label class="role role-student">
                        <input type="radio" name="role" value="student" checked>
                        <span class="role-box">
                            <svg viewBox="0 0 24 24"><path d="M12 3 1 9l11 6 9-4.9V17h2V9L12 3zm-6 9.2V16c0 1.7 2.7 4 6 4s6-2.3 6-4v-3.8l-6 3.3-6-3.3z"/></svg>
                            Student
                        </span>
                    </label>
                    <label class="role role-employer">
                        <input type="radio" name="role" value="employer">
                        <span class="role-box">
                            <svg viewBox="0 0 24 24"><path d="M10 3h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h4V5a2 2 0 0 1 2-2zm0 4h4V5h-4v2z"/></svg>
                            Employer
                        </span>
                    </label>
                    <label class="role role-admin">
                        <input type="radio" name="role" value="admin">
                        <span class="role-box">
                            <svg viewBox="0 0 24 24"><path d="M12 1 3 5v6c0 5.5 3.8 10.7 9 12 5.2-1.3 9-6.5 9-12V5l-9-4zm-1.5 15.5-4-4 1.4-1.4 2.6 2.6 6.1-6.1 1.4 1.4-7.5 7.5z"/></svg>
                            Admin
                        </span>
                    </label>
                </div>

                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" id="email" placeholder="you@g.bracu.ac.bd" required>
                </label>

                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Your password" required>
                </label>

                <button type="submit" class="btn">Sign in as <span id="roleName">Student</span></button>
            </form>

            <p class="card-link">New student? <a href="register.php">Create an account</a></p>
            <p class="card-link">New employer? <a href="register_employer.php">Register your company</a></p>
            <p class="card-foot">CSE370 · Group 4 · Section 14</p>
        </section>

    </main>

    <script>
        // Change the card colour and button text when a role is picked
        var card = document.getElementById("loginCard");
        var roleName = document.getElementById("roleName");
        var email = document.getElementById("email");
        var hints = {
            student: "you@g.bracu.ac.bd",
            employer: "hr@company.com",
            admin: "admin@bracu.ac.bd"
        };
        var password = document.querySelector('input[name="password"]');
        var radios = document.querySelectorAll('input[name="role"]');
        for (var i = 0; i < radios.length; i++) {
            radios[i].addEventListener("change", function () {
                card.setAttribute("data-role", this.value);
                roleName.textContent = this.value.charAt(0).toUpperCase() + this.value.slice(1);
                email.placeholder = hints[this.value];
                // A different role means a different account: clear the old details
                email.value = "";
                password.value = "";
            });
        }

        // If the browser shows this page from its Back cache, load it fresh instead
        window.addEventListener("pageshow", function (e) {
            if (e.persisted) { window.location.reload(); }
        });
    </script>
</body>
</html>
