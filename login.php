<?php
session_start();
require_once "config.php";

if (isset($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please enter username and password.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, first_name, last_name, username, password_hash
             FROM students WHERE username = ? LIMIT 1"
        );

        $stmt->execute([$username]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student && password_verify($password, $student["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["student_id"] = $student["id"];
            $_SESSION["student_name"] = $student["first_name"] . " " . $student["last_name"];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login | Student Registration Portal</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #101d38, #243d65);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
}

.login-wrapper {
    width: 100%;
    max-width: 950px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
}

.login-info {
    background: linear-gradient(145deg, #142b50, #243e68);
    color: white;
    padding: 55px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.brand-mark {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #bd923e;
    color: white;
    font-size: 30px;
    font-weight: bold;
    border-radius: 14px;
    margin-bottom: 35px;
}

.login-info h1 {
    font-size: 34px;
    line-height: 1.3;
    margin-bottom: 18px;
}

.login-info h1 span {
    color: #e1b95e;
}

.login-info p {
    color: #d2dbea;
    line-height: 1.8;
    font-size: 15px;
}

.info-line {
    width: 65px;
    height: 4px;
    background: #bd923e;
    margin: 25px 0;
    border-radius: 5px;
}

.login-form {
    padding: 55px 45px;
}

.login-form h2 {
    color: #142b50;
    font-size: 29px;
    margin-bottom: 10px;
}

.subtitle {
    color: #7b8492;
    font-size: 14px;
    margin-bottom: 30px;
}

label {
    display: block;
    color: #26334a;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 9px;
}

.input-group {
    margin-bottom: 22px;
}

input {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #dce1e8;
    border-radius: 9px;
    outline: none;
    font-size: 14px;
    transition: 0.3s;
}

input:focus {
    border-color: #bd923e;
    box-shadow: 0 0 0 3px rgba(189,146,62,0.12);
}

.login-btn {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 9px;
    background: #142b50;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    background: #bd923e;
    transform: translateY(-2px);
}

.error {
    background: #fff0f0;
    color: #c0392b;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.register-text {
    text-align: center;
    margin-top: 25px;
    font-size: 14px;
    color: #777;
}

.register-text a {
    color: #bd923e;
    font-weight: bold;
    text-decoration: none;
}

.register-text a:hover {
    text-decoration: underline;
}

.back-home {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #52627a;
    text-decoration: none;
    font-size: 13px;
}

@media(max-width: 700px) {
    .login-wrapper {
        grid-template-columns: 1fr;
    }

    .login-info {
        padding: 35px 28px;
    }

    .login-info h1 {
        font-size: 27px;
    }

    .login-form {
        padding: 35px 28px;
    }
}
</style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-info">

        <div class="brand-mark">S</div>

        <h1>Welcome to <span>Student</span> Portal</h1>

        <div class="info-line"></div>

        <p>
            Your educational journey starts here.
            Access your registration details, manage your
            profile and stay connected with your academic journey.
        </p>

    </div>

    <div class="login-form">

        <h2>Welcome Back!</h2>

        <p class="subtitle">
            Login to access your student dashboard.
        </p>

        <?php if ($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="input-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Enter your username"
                    required
                >
            </div>

            <div class="input-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="login-btn">
                Login to Account
            </button>

        </form>

        <div class="register-text">
            Don't have an account?
            <a href="index.php">Register Now</a>
        </div>

        <a href="index.php" class="back-home">
            ← Back to Registration
        </a>

    </div>

</div>

</body>
</html>