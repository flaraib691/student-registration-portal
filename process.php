<?php
session_start();

require_once "config.php";
require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$uploadedFiles = [];

try {

    // SECURITY CHECKS

    if (
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")
    ) {
        throw new Exception("Invalid form session. Please try again.");
    }

    if (!empty($_POST["website"])) {
        throw new Exception("Invalid submission.");
    }

    if (
        empty($_POST["robot_check"]) ||
        empty($_POST["terms"])
    ) {
        throw new Exception("Please complete CAPTCHA and accept terms.");
    }

    $answer = (int)($_POST["captcha_answer"] ?? -1);

    $correctAnswer =
        (int)($_SESSION["captcha_a"] ?? 0) +
        (int)($_SESSION["captcha_b"] ?? 0);

    if ($answer !== $correctAnswer) {
        throw new Exception("Incorrect CAPTCHA answer.");
    }


    // COLLECT FORM DATA

    $fields = [
        "first_name",
        "last_name",
        "dob",
        "gender",
        "cnic",
        "nationality",
        "religion",
        "email",
        "phone",
        "whatsapp",
        "current_address",
        "city",
        "province",
        "postal_code",
        "permanent_address",
        "guardian_name",
        "guardian_relation",
        "guardian_occupation",
        "guardian_phone",
        "emergency_phone",
        "institute_type",
        "education_level",
        "previous_institute",
        "current_institute",
        "qualification",
        "result",
        "program",
        "shift",
        "session",
        "username"
    ];

    $data = [];

    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
    }


    // REQUIRED FIELDS

    $required = [
        "first_name",
        "last_name",
        "dob",
        "gender",
        "cnic",
        "email",
        "phone",
        "current_address",
        "city",
        "province",
        "permanent_address",
        "guardian_name",
        "guardian_relation",
        "guardian_phone",
        "emergency_phone",
        "institute_type",
        "education_level",
        "previous_institute",
        "qualification",
        "result",
        "program",
        "username"
    ];

    foreach ($required as $field) {
        if ($data[$field] === "") {
            throw new Exception("Please complete all required fields.");
        }
    }


    // VALIDATION

    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Please enter a valid email address.");
    }

    if (!preg_match('/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/', $data["cnic"])) {
        throw new Exception("Enter CNIC in 12345-1234567-1 format.");
    }

    if (!in_array($data["gender"], ["Male", "Female", "Other"], true)) {
        throw new Exception("Invalid gender selection.");
    }

    if (!in_array($data["institute_type"], [
        "School", "College", "University",
        "Academy", "Technical Institute", "Other"
    ], true)) {
        throw new Exception("Invalid institute type.");
    }

    if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $data["username"])) {
        throw new Exception("Username must be 4-30 characters.");
    }

    $dob = DateTime::createFromFormat("!Y-m-d", $data["dob"]);

    if (!$dob || $dob->format("Y-m-d") !== $data["dob"] ||
        $data["dob"] > date("Y-m-d")) {
        throw new Exception("Please enter a valid date of birth.");
    }

    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if (strlen($password) < 8) {
        throw new Exception("Password must contain at least 8 characters.");
    }

    if ($password !== $confirm) {
        throw new Exception("Passwords do not match.");
    }


    // DUPLICATE CHECK

    $check = $pdo->prepare(
        "SELECT id FROM students
         WHERE email = ? OR username = ? OR cnic = ?
         LIMIT 1"
    );

    $check->execute([
        $data["email"],
        $data["username"],
        $data["cnic"]
    ]);

    if ($check->fetch()) {
        throw new Exception("Email, username or CNIC already registered.");
    }


    // SECURE FILE UPLOAD

    $uploadDir = "uploads";

    make_directory($uploadDir);

    $imageTypes = [
        "image/jpeg",
        "image/png"
    ];

    $documentTypes = [
        "application/pdf",
        "image/jpeg",
        "image/png"
    ];

    $profile = upload_file(
        "profile_picture",
        "$uploadDir/profiles",
        $imageTypes
    );

    $uploadedFiles[] = $profile;

    $academic = upload_file(
        "academic_document",
        "$uploadDir/documents",
        $documentTypes
    );

    $uploadedFiles[] = $academic;

    $cnicFile = upload_file(
        "cnic_document",
        "$uploadDir/documents",
        $documentTypes
    );

    $uploadedFiles[] = $cnicFile;


    // SAVE DATABASE RECORD

    $sql = "INSERT INTO students (
        first_name, last_name, dob, gender,
        cnic, nationality, religion, profile_picture,
        email, phone, whatsapp,
        current_address, city, province, postal_code,
        permanent_address,
        guardian_name, guardian_relation,
        guardian_occupation, guardian_phone, emergency_phone,
        institute_type, education_level,
        previous_institute, current_institute,
        qualification, result, program, shift, session_name,
        academic_document, cnic_document,
        username, password_hash
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $data["first_name"],
        $data["last_name"],
        $data["dob"],
        $data["gender"],
        $data["cnic"],
        $data["nationality"],
        $data["religion"],
        $profile,
        $data["email"],
        $data["phone"],
        $data["whatsapp"],
        $data["current_address"],
        $data["city"],
        $data["province"],
        $data["postal_code"],
        $data["permanent_address"],
        $data["guardian_name"],
        $data["guardian_relation"],
        $data["guardian_occupation"],
        $data["guardian_phone"],
        $data["emergency_phone"],
        $data["institute_type"],
        $data["education_level"],
        $data["previous_institute"],
        $data["current_institute"],
        $data["qualification"],
        $data["result"],
        $data["program"],
        $data["shift"],
        $data["session"],
        $academic,
        $cnicFile,
        $data["username"],
        password_hash($password, PASSWORD_DEFAULT)
    ]);


    // SUCCESS

    $_SESSION["student_id"] = $pdo->lastInsertId();

    unset(
        $_SESSION["csrf_token"],
        $_SESSION["captcha_a"],
        $_SESSION["captcha_b"]
    );

    header("Location: success.php");
    exit;


} catch (Throwable $e) {

    // REMOVE UPLOADED FILES IF REGISTRATION FAILS

    foreach ($uploadedFiles as $file) {
        if ($file) {
            $paths = [
                "uploads/profiles/$file",
                "uploads/documents/$file"
            ];

            foreach ($paths as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }
        }
    }

    error_log($e->getMessage());

    $_SESSION["error_message"] =
        $e instanceof PDOException
        ? "Registration could not be completed. Please check your information."
        : $e->getMessage();

    header("Location: error.php");
    exit;
}
?>
