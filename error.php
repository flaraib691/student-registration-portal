<?php
session_start();

$message = $_SESSION["error_message"]
    ?? "Something went wrong. Please try again.";

unset($_SESSION["error_message"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Error</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div style="min-height:100vh;display:grid;place-items:center;padding:20px;">
    <div style="background:white;padding:45px 30px;text-align:center;max-width:500px;width:100%;box-shadow:0 20px 60px #101d3515;border-radius:12px;">

        <div style="font-size:60px;color:#dc3545;">!</div>

        <h1 style="color:#101d35;margin:20px 0;">
            Registration Failed
        </h1>

        <p style="color:#7e8999;line-height:1.8;">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <a href="index.php#registration" class="hero-button">
            Try Again →
        </a>

    </div>
</div>

</body>
</html>
