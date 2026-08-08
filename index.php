<?php
require __DIR__ . "/config.php";

// If already logged in, send straight to the right dashboard
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["role"] === "professor") {
        header("Location: /lms/professor/dashboard.php");
    } else {
        header("Location: /lms/student/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - Home</title>
    <link rel="stylesheet" href="/lms/assets/css/style.css">
</head>
<body>
    <?php include __DIR__ . "/includes/header.php"; ?>

    <main id="main-content">
        <div class="container">
            <div class="card" style="max-width: 640px; margin: 40px auto; text-align: center;">
                <h1>Welcome to the LMS</h1>
                <p>An accessible learning platform for students and professors, with AI-powered explanations in Persian, English, and Bengali.</p>
                <a href="/lms/login.php" class="btn">Log in</a>
                <a href="/lms/register.php" class="btn btn-secondary" style="margin-left: 10px;">Register</a>
            </div>
        </div>
    </main>

    <?php include __DIR__ . "/includes/footer.php"; ?>
</body>
</html>
