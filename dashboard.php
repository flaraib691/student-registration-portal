<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$_SESSION["student_id"]]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_destroy();
    header("Location: login.php");
    exit;
}

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard-container">

    <div class="dashboard-header">

        <div>
            <h1>Welcome, <?= e($student["first_name"]) ?>!</h1>
            <p>Your Student Registration Portal Dashboard</p>
        </div>

        <a href="logout.php" class="dashboard-logout">Logout</a>

    </div>

    <div class="dashboard-content">

        <div class="dashboard-card">
            <h2>Personal Information</h2>

            <p><strong>Full Name:</strong> <?= e($student["first_name"] . " " . $student["last_name"]) ?></p>
            <p><strong>Date of Birth:</strong> <?= e($student["dob"]) ?></p>
            <p><strong>Gender:</strong> <?= e($student["gender"]) ?></p>
            <p><strong>CNIC:</strong> <?= e($student["cnic"]) ?></p>
            <p><strong>Nationality:</strong> <?= e($student["nationality"]) ?></p>
            <p><strong>Religion:</strong> <?= e($student["religion"]) ?></p>
        </div>

        <div class="dashboard-card">
            <h2>Contact Information</h2>

            <p><strong>Email:</strong> <?= e($student["email"]) ?></p>
            <p><strong>Phone:</strong> <?= e($student["phone"]) ?></p>
            <p><strong>WhatsApp:</strong> <?= e($student["whatsapp"]) ?></p>
            <p><strong>City:</strong> <?= e($student["city"]) ?></p>
            <p><strong>Province:</strong> <?= e($student["province"]) ?></p>
            <p><strong>Address:</strong> <?= e($student["current_address"]) ?></p>
        </div>

        <div class="dashboard-card">
            <h2>Guardian Information</h2>

            <p><strong>Guardian Name:</strong> <?= e($student["guardian_name"]) ?></p>
            <p><strong>Relation:</strong> <?= e($student["guardian_relation"]) ?></p>
            <p><strong>Occupation:</strong> <?= e($student["guardian_occupation"]) ?></p>
            <p><strong>Guardian Phone:</strong> <?= e($student["guardian_phone"]) ?></p>
            <p><strong>Emergency Phone:</strong> <?= e($student["emergency_phone"]) ?></p>
        </div>

        <div class="dashboard-card">
            <h2>Academic Information</h2>

            <p><strong>Institute Type:</strong> <?= e($student["institute_type"]) ?></p>
            <p><strong>Education Level:</strong> <?= e($student["education_level"]) ?></p>
            <p><strong>Previous Institute:</strong> <?= e($student["previous_institute"]) ?></p>
            <p><strong>Current Institute:</strong> <?= e($student["current_institute"]) ?></p>
            <p><strong>Qualification:</strong> <?= e($student["qualification"]) ?></p>
            <p><strong>Result:</strong> <?= e($student["result"]) ?></p>
            <p><strong>Program:</strong> <?= e($student["program"]) ?></p>
            <p><strong>Shift:</strong> <?= e($student["shift"]) ?></p>
            <p><strong>Admission Session:</strong> <?= e($student["session_name"]) ?></p>
        </div>

    </div>

</div>

</body>
</html>