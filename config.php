<?php
$host   = "sql105.bytecluster.com";
$dbname = "if0_43720628_student_registration";
$dbuser = "if0_43720628";
$dbpass = "RubinAaa@6789";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>