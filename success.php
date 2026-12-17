<?php
session_start();

if (empty($_SESSION["student_id"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div style="min-height:100vh;display:grid;place-items:center;padding:20px;">
    <div style="background:white;padding:50px 30px;text-align:center;max-width:500px;width:100%;box-shadow:0 20px 60px #101d3515;border-radius:12px;">

        <div style="font-size:65px;color:#198754;">✓</div>

        <h1 style="color:#101d35;margin:20px 0;">Congratulations!</h1>

        <p style="color:#7e8999;line-height:1.8;">
            Your student registration has been submitted successfully.
            Your registration ID is:
        </p>

        <h2 style="color:#c49a58;margin:20px;">
            #<?= htmlspecialchars($_SESSION["student_id"]) ?>
        </h2>

        <a href="login.php" class="hero-button">
            Go To Student Login →
        </a>

    </div>
</div>

</body>
</html>
